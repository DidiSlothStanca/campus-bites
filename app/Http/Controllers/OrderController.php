<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusEvent;
use App\Models\PickupSlot;
use App\Models\StockMovement;
use App\Models\Student;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function studentLoginForm()
    {
        return view('student-login');
    }

    public function studentLogin(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'nullable|string|max:100',
            'student_id_number' => 'required|string|max:40',
            'password' => 'required|string|min:6|max:100',
        ]);

        $nim = trim($validated['student_id_number']);
        $student = Student::where('nim', $nim)->first();

        if ($student) {
            if (!Hash::check($validated['password'], $student->password)) {
                return back()->withErrors([
                    'password' => 'Incorrect password for NIM ' . $nim . '.',
                ])->withInput();
            }
        } else {
            if (empty($validated['student_name'])) {
                return back()->withErrors([
                    'student_name' => 'Enter your full name to create your student account.',
                ])->withInput();
            }

            $student = Student::create([
                'name' => $validated['student_name'],
                'nim' => $nim,
                'password' => $validated['password'],
            ]);
        }

        Order::whereNull('student_id')
            ->where('student_id_number', $nim)
            ->update(['student_id' => $student->id]);

        $request->session()->regenerate();

        session([
            'student_user' => [
                'id' => $student->id,
                'name' => $student->name,
                'nim' => $student->nim,
            ],
            'student_account_id' => $student->id,
        ]);

        return redirect()->route('home')->with('status', 'Welcome, ' . $student->name . '! You are signed in.');
    }

    public function studentLogout(Request $request)
    {
        session()->forget(['student_user', 'student_account_id']);
        $request->session()->regenerate();

        return redirect()->route('home')->with('status', 'Logged out from Student session.');
    }

    public function checkoutForm()
    {
        $student = $this->currentStudent();

        if (!$student) {
            return redirect()->route('student.login')->with('status', 'Sign in to your student account before checking out.');
        }

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('status', 'Your cart is empty. Please pick a canteen and menu first.');
        }

        $orderType = session('order_type', 'dine_in');
        $totalAmount = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);
        $cartStock = Menu::whereIn('id', array_keys($cart))->pluck('stock', 'id');
        $hasStockIssue = collect($cart)->contains(
            fn ($item) => ($cartStock[$item['menu_id']] ?? 0) < $item['qty']
        );

        $canteenIds = Menu::whereIn('id', array_keys($cart))->pluck('canteen_id')->unique();
        $closedCanteens = \App\Models\Canteen::whereIn('id', $canteenIds)->where('is_open', false)->pluck('name');
        $hasClosedCanteen = $closedCanteens->isNotEmpty();

        $pickupSlots = PickupSlot::where('is_active', true)
            ->orderBy('start_time')
            ->get()
            ->map(function (PickupSlot $slot) {
                $used = Order::where('pickup_slot_id', $slot->id)
                    ->whereDate('created_at', today())
                    ->where('status', '!=', 'Cancelled')
                    ->count();

                $slot->used_today = $used;
                $slot->remaining = max(0, $slot->capacity - $used);

                return $slot;
            });

        return view('checkout', compact(
            'cart',
            'orderType',
            'student',
            'totalAmount',
            'cartStock',
            'hasStockIssue',
            'closedCanteens',
            'hasClosedCanteen',
            'pickupSlots'
        ));
    }

    public function placeOrder(Request $request)
    {
        $student = $this->currentStudent();

        if (!$student) {
            return redirect()->route('student.login')->with('status', 'Your student session expired. Please sign in again.');
        }

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('status', 'Cart is empty.');
        }

        $validated = $request->validate([
            'order_type' => 'required|in:dine_in,take_away,delivery',
            'pickup_slot_id' => 'required|exists:pickup_slots,id',
            'delivery_location' => 'nullable|string|max:150',
            'payment_method' => 'required|in:qris,e_wallet,cash_counter',
            'notes' => 'nullable|string|max:255',
        ]);

        $slot = PickupSlot::where('is_active', true)->findOrFail($validated['pickup_slot_id']);

        $deliveryLoc = $validated['delivery_location'] ?? null;
        if ($validated['order_type'] === 'delivery' && empty($deliveryLoc)) {
            $deliveryLoc = 'Campus Area (Specify Building/Room)';
        }

        $itemsByCanteen = [];
        foreach ($cart as $item) {
            $menu = Menu::with('canteen')->find($item['menu_id']);
            if ($menu) {
                $itemsByCanteen[$menu->canteen_id][] = [
                    'menu' => $menu,
                    'qty' => $item['qty'],
                ];
            }
        }

        if (empty($itemsByCanteen)) {
            return redirect()->route('home')->with('error', 'The menus in your cart are no longer available.');
        }

        $closed = \App\Models\Canteen::whereIn('id', array_keys($itemsByCanteen))
            ->where('is_open', false)
            ->pluck('name');

        if ($closed->isNotEmpty()) {
            throw ValidationException::withMessages([
                'cart' => $closed->implode(', ') . ' is currently closed. Remove those items or try again later.',
            ]);
        }

        $slotUsage = Order::where('pickup_slot_id', $slot->id)
            ->whereDate('created_at', today())
            ->where('status', '!=', 'Cancelled')
            ->count();

        if ($slotUsage + count($itemsByCanteen) > $slot->capacity) {
            throw ValidationException::withMessages([
                'pickup_slot_id' => 'This pickup slot is full. Please choose another time.',
            ]);
        }

        session([
            'order_type' => $validated['order_type'],
        ]);

        $createdOrderIds = [];

        DB::transaction(function () use ($itemsByCanteen, $validated, $deliveryLoc, $slot, $student, &$createdOrderIds) {
            foreach ($itemsByCanteen as $canteenId => $rows) {
                $resolved = [];
                $total = 0;

                foreach ($rows as $row) {
                    $menu = Menu::whereKey($row['menu']->id)->lockForUpdate()->first();

                    if (!$menu) {
                        throw ValidationException::withMessages([
                            'cart' => 'One of the menus in your cart is no longer available. Please refresh your cart.',
                        ]);
                    }

                    if ($menu->stock < $row['qty']) {
                        throw ValidationException::withMessages([
                            'cart' => $menu->stock > 0
                                ? 'Only ' . $menu->stock . ' portion(s) of "' . $menu->name . '" are left. Please adjust your cart.'
                                : '"' . $menu->name . '" just sold out. Please remove it from your cart.',
                        ]);
                    }

                    $total += (float) $menu->price * $row['qty'];
                    $resolved[] = ['menu' => $menu, 'qty' => $row['qty']];
                }

                $order = Order::create([
                    'order_code' => 'ORD-' . strtoupper(Str::random(6)),
                    'canteen_id' => $canteenId,
                    'student_id' => $student->id,
                    'student_name' => $student->name,
                    'student_id_number' => $student->nim,
                    'order_type' => $validated['order_type'],
                    'pickup_time' => $slot->label,
                    'pickup_slot_id' => $slot->id,
                    'delivery_location' => $deliveryLoc,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'unpaid',
                    'total_price' => $total,
                    'status' => 'Pending',
                    'status_updated_at' => now(),
                    'notes' => $validated['notes'] ?? null,
                ]);

                OrderStatusEvent::create([
                    'order_id' => $order->id,
                    'status' => 'Pending',
                    'note' => 'Order placed by student.',
                ]);

                $createdOrderIds[] = $order->id;

                foreach ($resolved as $row) {
                    $menu = $row['menu'];

                    $menu->stock = $menu->stock - $row['qty'];
                    $menu->is_available = $menu->stock > 0;
                    $menu->save();

                    StockMovement::create([
                        'menu_id' => $menu->id,
                        'order_id' => $order->id,
                        'type' => 'order',
                        'change' => -$row['qty'],
                        'stock_after' => $menu->stock,
                        'note' => 'Stock reserved by order ' . $order->order_code . '.',
                    ]);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'unit_price' => $menu->price,
                        'qty' => $row['qty'],
                        'subtotal' => (float) $menu->price * $row['qty'],
                    ]);
                }
            }
        });

        $myOrderIds = array_unique(array_merge(session('my_order_ids', []), $createdOrderIds));
        session([
            'my_order_ids' => $myOrderIds,
            'last_notification' => 'Order placed for ' . $slot->label . '.',
        ]);
        session()->forget('cart');

        return redirect()->route('orders.history')->with('status', 'Order placed! The canteen owner has been notified.');
    }

    public function orderHistory()
    {
        $student = $this->currentStudent();

        if (!$student) {
            return redirect()->route('student.login')->with('status', 'Sign in to see your order history.');
        }

        $myOrderIds = session('my_order_ids', []);

        $orders = Order::with(['canteen', 'items', 'statusEvents', 'pickupSlot'])
            ->where(function ($query) use ($student, $myOrderIds) {
                $query->where('student_id', $student->id);

                if (!empty($myOrderIds)) {
                    $query->orWhereIn('id', $myOrderIds);
                }
            })
            ->latest()
            ->get();

        $notifications = $orders->map(function ($order) {
            $locText = $order->delivery_location ? " • Location: {$order->delivery_location}" : '';
            $statusMessage = match ($order->status) {
                'Preparing' => "Canteen {$order->canteen->name} is preparing order {$order->order_code} for {$order->student_name}{$locText}.",
                'Ready' => "Order {$order->order_code} for {$order->student_name} at {$order->canteen->name} is READY ({$order->pickup_time}){$locText}!",
                'Completed' => "Order {$order->order_code} has been completed. Enjoy your meal!",
                'Cancelled' => "Order {$order->order_code} was cancelled. " . ($order->cancelled_reason ?: ''),
                default => "Order {$order->order_code} under {$order->student_name} sent to {$order->canteen->name} • Time: {$order->pickup_time}{$locText}.",
            };

            return [
                'code' => $order->order_code,
                'canteen' => $order->canteen->name,
                'status' => $order->status,
                'message' => $statusMessage,
            ];
        });

        return view('orders-history', compact('orders', 'notifications', 'student'));
    }

    public function statusFeed()
    {
        $student = $this->currentStudent();

        if (!$student) {
            return response()->json(['authenticated' => false, 'signature' => null]);
        }

        $myOrderIds = session('my_order_ids', []);
        $orders = Order::where(function ($query) use ($student, $myOrderIds) {
            $query->where('student_id', $student->id);

            if (!empty($myOrderIds)) {
                $query->orWhereIn('id', $myOrderIds);
            }
        })->get(['id', 'status', 'payment_status', 'status_updated_at', 'updated_at']);

        $signature = md5($orders->map(fn ($order) => $order->id . ':' . $order->status . ':' . $order->payment_status . ':' . optional($order->updated_at)->timestamp)->implode('|'));

        return response()->json([
            'authenticated' => true,
            'signature' => $signature,
            'orders' => $orders->map(fn ($order) => [
                'id' => $order->id,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'updated_at' => optional($order->updated_at)->toIso8601String(),
            ])->values(),
        ]);
    }

    public function uploadPaymentProof(Request $request, Order $order)
    {
        $this->authorizeStudentOrder($order);

        $validated = $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        if ($order->payment_status === 'paid') {
            return back()->with('error', 'This order is already marked as paid.');
        }

        if ($order->payment_proof) {
            ImageUploader::deleteManaged($order->payment_proof);
        }

        $path = ImageUploader::store(
            $request->file('payment_proof'),
            'images/payments',
            'payment-' . $order->order_code,
            1600
        );

        $order->update([
            'payment_proof' => $path,
            'payment_status' => 'pending_verification',
            'status_updated_at' => now(),
        ]);

        OrderStatusEvent::create([
            'order_id' => $order->id,
            'status' => $order->status,
            'note' => 'Payment proof uploaded by student.',
        ]);

        return back()->with('status', 'Payment proof uploaded. The canteen owner will verify it.');
    }

    public function reorder(Order $order)
    {
        $this->authorizeStudentOrder($order);

        $cart = session('cart', []);
        $added = 0;
        $skipped = [];

        foreach ($order->items as $item) {
            $menu = Menu::with('canteen')->find($item->menu_id);

            if (!$menu || !$menu->canteen->is_open || $menu->stock <= 0) {
                $skipped[] = $item->menu_name;

                continue;
            }

            $qty = min((int) $item->qty, (int) $menu->stock);

            if ($qty <= 0) {
                $skipped[] = $item->menu_name;

                continue;
            }

            if (isset($cart[$menu->id])) {
                $cart[$menu->id]['qty'] = min($cart[$menu->id]['qty'] + $qty, $menu->stock);
            } else {
                $cart[$menu->id] = [
                    'menu_id' => $menu->id,
                    'name' => $menu->name,
                    'price' => (float) $menu->price,
                    'canteen_id' => $menu->canteen_id,
                    'canteen_name' => $menu->canteen->name,
                    'qty' => $qty,
                ];
            }

            $added++;
        }

        if ($added === 0) {
            return back()->with('error', 'No items from this order are currently available.');
        }

        session(['cart' => $cart]);

        $message = $added . ' item' . ($added === 1 ? '' : 's') . ' added back to your cart.';

        if (!empty($skipped)) {
            $message .= ' Unavailable: ' . implode(', ', array_unique($skipped)) . '.';
        }

        return redirect()->route('checkout.index')->with('status', $message);
    }

    private function currentStudent(): ?Student
    {
        $id = session('student_account_id');

        if (!$id) {
            return null;
        }

        return Student::find($id);
    }

    private function authorizeStudentOrder(Order $order): void
    {
        $student = $this->currentStudent();
        $myOrderIds = session('my_order_ids', []);

        if (!$student || ($order->student_id !== $student->id && !in_array($order->id, $myOrderIds, true))) {
            abort(403);
        }
    }
}
