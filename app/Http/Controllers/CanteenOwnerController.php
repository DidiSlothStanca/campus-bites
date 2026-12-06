<?php

namespace App\Http\Controllers;

use App\Models\Canteen;
use App\Models\Menu;
use App\Models\MenuRating;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusEvent;
use App\Models\PickupSlot;
use App\Models\StockMovement;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CanteenOwnerController extends Controller
{
    public function loginForm()
    {
        $canteens = Canteen::orderBy('id')->get();

        return view('owner-login', compact('canteens'));
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:80',
            'password' => 'required|string',
        ]);

        $username = trim($validated['username']);
        $canteen = Canteen::where('owner_username', $username)
            ->orWhere('slug', $username)
            ->orWhere('name', $username)
            ->first();

        if (!$canteen || !Hash::check($validated['password'], $canteen->owner_password)) {
            return back()->withErrors([
                'username' => 'Invalid owner username or password.',
            ])->withInput();
        }

        $request->session()->regenerate();
        session(['owner_canteen_id' => $canteen->id]);

        return redirect()->route('owner.dashboard')->with('status', 'Signed in as ' . $canteen->name . ' Owner.');
    }

    public function logout(Request $request)
    {
        session()->forget('owner_canteen_id');
        $request->session()->regenerate();

        return redirect()->route('owner.login')->with('status', 'Logged out from Canteen Owner dashboard.');
    }

    public function dashboard(Request $request)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $menus = Menu::where('canteen_id', $canteen->id)->get();

        $outOfStockCount = $menus->where('stock', '<=', 0)->count();
        $lowStockCount = $menus->filter(fn ($menu) => $menu->stock > 0 && $menu->stock <= 5)->count();
        $totalStock = $menus->sum('stock');
        $lowStockMenus = $menus->where('stock', '<=', 5)->sortBy('stock')->take(6)->values();

        $todayOrdersQuery = Order::where('canteen_id', $canteen->id)->whereDate('created_at', today());
        $todayOrderCount = (clone $todayOrdersQuery)->count();
        $todayRevenue = (clone $todayOrdersQuery)->where('status', '!=', 'Cancelled')->sum('total_price');
        $activeOrdersCount = Order::where('canteen_id', $canteen->id)
            ->whereIn('status', ['Pending', 'Preparing', 'Ready'])
            ->count();

        $categories = ['Main Meals', 'Snacks', 'Drinks'];
        $categoryCounts = collect($categories)
            ->mapWithKeys(fn ($category) => [$category => $menus->where('category', $category)->count()])
            ->all();

        $menuCategory = (string) $request->query('menu_category', 'Main Meals');
        if (!in_array($menuCategory, $categories, true)) {
            $menuCategory = 'Main Meals';
        }

        $menuSearch = trim((string) $request->query('menu_q', ''));
        $menuSearch = mb_substr($menuSearch, 0, 80);

        $menuSortOptions = [
            'newest' => 'Newest',
            'oldest' => 'Oldest',
            'best_selling' => 'Best selling',
            'best_rating' => 'Top rated',
            'name_asc' => 'Name A–Z',
        ];

        $menuSort = (string) $request->query('menu_sort', 'newest');
        if (!array_key_exists($menuSort, $menuSortOptions)) {
            $menuSort = 'newest';
        }

        $menuQuery = Menu::query()
            ->where('canteen_id', $canteen->id)
            ->where('category', $menuCategory)
            ->withAvg('ratings as average_rating', 'rating')
            ->withCount('ratings')
            ->withSum('orderItems as sold_count', 'qty')
            ->with('images');

        if ($menuSearch !== '') {
            $menuQuery->where(function ($query) use ($menuSearch) {
                $query->where('name', 'like', '%' . $menuSearch . '%')
                    ->orWhere('description', 'like', '%' . $menuSearch . '%');
            });
        }

        $menuQuery = match ($menuSort) {
            'oldest' => $menuQuery->orderBy('created_at')->orderBy('id'),
            'best_selling' => $menuQuery
                ->orderByDesc(OrderItem::selectRaw('coalesce(sum(qty), 0)')->whereColumn('menu_id', 'menus.id'))
                ->orderBy('name')
                ->orderBy('id'),
            'best_rating' => $menuQuery
                ->orderByDesc(MenuRating::selectRaw('avg(rating)')->whereColumn('menu_id', 'menus.id'))
                ->orderByDesc(MenuRating::selectRaw('count(*)')->whereColumn('menu_id', 'menus.id'))
                ->orderBy('name')
                ->orderBy('id'),
            'name_asc' => $menuQuery->orderBy('name')->orderBy('id'),
            default => $menuQuery->orderByDesc('created_at')->orderByDesc('id'),
        };

        $menuList = $menuQuery->paginate(9, ['*'], 'menu_page')->withQueryString();

        $trashedMenus = Menu::onlyTrashed()
            ->where('canteen_id', $canteen->id)
            ->with('images')
            ->latest('deleted_at')
            ->get();

        $pendingReviews = MenuRating::with('menu')
            ->where('review_status', 'pending')
            ->whereHas('menu', fn ($query) => $query->where('canteen_id', $canteen->id))
            ->latest()
            ->get();

        $recentReviews = MenuRating::with('menu')
            ->where('review_status', 'approved')
            ->whereNotNull('comment')
            ->whereHas('menu', fn ($query) => $query->where('canteen_id', $canteen->id))
            ->latest()
            ->take(5)
            ->get();

        $orderStatuses = ['All', 'Pending', 'Preparing', 'Ready', 'Completed', 'Cancelled'];
        $orderStatusFilter = (string) $request->query('order_status', 'All');
        if (!in_array($orderStatusFilter, $orderStatuses, true)) {
            $orderStatusFilter = 'All';
        }

        $paymentStatuses = ['All', 'unpaid', 'pending_verification', 'paid', 'refunded'];
        $paymentFilter = (string) $request->query('payment_status', 'All');
        if (!in_array($paymentFilter, $paymentStatuses, true)) {
            $paymentFilter = 'All';
        }

        $orderSearch = trim((string) $request->query('order_q', ''));
        $orderSearch = mb_substr($orderSearch, 0, 80);
        $orderDate = (string) $request->query('order_date', '');

        $ordersQuery = Order::with(['items', 'statusEvents', 'pickupSlot'])
            ->where('canteen_id', $canteen->id)
            ->when($orderStatusFilter !== 'All', fn ($query) => $query->where('status', $orderStatusFilter))
            ->when($paymentFilter !== 'All', fn ($query) => $query->where('payment_status', $paymentFilter))
            ->when($orderDate !== '', fn ($query) => $query->whereDate('created_at', $orderDate))
            ->when($orderSearch !== '', function ($query) use ($orderSearch) {
                $query->where(function ($inner) use ($orderSearch) {
                    $inner->where('order_code', 'like', '%' . $orderSearch . '%')
                        ->orWhere('student_name', 'like', '%' . $orderSearch . '%')
                        ->orWhere('student_id_number', 'like', '%' . $orderSearch . '%');
                });
            })
            ->latest();

        $orders = $ordersQuery->paginate(8, ['*'], 'orders_page')->withQueryString();
        $pendingOrdersCount = Order::where('canteen_id', $canteen->id)->where('status', 'Pending')->count();

        $pickupSlots = PickupSlot::where('is_active', true)
            ->orderBy('start_time')
            ->get()
            ->map(function (PickupSlot $slot) use ($canteen) {
                $slot->used_today = Order::where('canteen_id', $canteen->id)
                    ->where('pickup_slot_id', $slot->id)
                    ->whereDate('created_at', today())
                    ->where('status', '!=', 'Cancelled')
                    ->count();

                return $slot;
            });

        return view('owner-dashboard', compact(
            'canteen',
            'orders',
            'pendingOrdersCount',
            'outOfStockCount',
            'lowStockCount',
            'totalStock',
            'lowStockMenus',
            'todayOrderCount',
            'todayRevenue',
            'activeOrdersCount',
            'menuCategory',
            'menuSearch',
            'menuSort',
            'menuSortOptions',
            'categoryCounts',
            'menuList',
            'trashedMenus',
            'pendingReviews',
            'recentReviews',
            'orderStatuses',
            'orderStatusFilter',
            'paymentStatuses',
            'paymentFilter',
            'orderSearch',
            'orderDate',
            'pickupSlots'
        ));
    }

    public function updateCanteen(Request $request)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $validated = $request->validate([
            'location' => 'required|string|max:150',
            'open_hours' => 'nullable|string|max:80',
            'description' => 'nullable|string|max:500',
        ]);

        $canteen->update([
            'location' => $validated['location'],
            'open_hours' => $validated['open_hours'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_open' => $request->boolean('is_open'),
        ]);

        return back()->with('status', $canteen->name . ' is now ' . ($canteen->is_open ? 'OPEN' : 'CLOSED') . ' and stall details were updated.');
    }

    public function storeMenu(Request $request)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'category' => 'required|in:Main Meals,Snacks,Drinks',
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:500|max:1000000',
            'stock' => 'required|integer|min:0|max:9999',
            'images' => 'nullable|array|max:3',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $paths = [];

        foreach ($request->file('images', []) as $file) {
            $paths[] = ImageUploader::store($file, 'images/menus/uploads', $validated['name']);
        }

        $menu = Menu::create([
            'canteen_id' => $canteen->id,
            'name' => $validated['name'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? '',
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'is_available' => $validated['stock'] > 0,
            'image_url' => $paths[0] ?? null,
        ]);

        foreach ($paths as $index => $path) {
            $menu->images()->create([
                'path' => $path,
                'sort_order' => $index,
            ]);
        }

        if ($validated['stock'] > 0) {
            StockMovement::create([
                'menu_id' => $menu->id,
                'type' => 'initial',
                'change' => $validated['stock'],
                'stock_after' => $validated['stock'],
                'note' => 'Initial stock when the menu was created.',
            ]);
        }

        $photoNote = $paths
            ? ' with ' . count($paths) . ' photo' . (count($paths) > 1 ? 's' : '') . '.'
            : ' without photos yet.';

        return back()->with(
            'status',
            '"' . $menu->name . '" added to ' . $menu->category . $photoNote
        );
    }

    public function editMenu(int $menuId)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $menu = Menu::where('canteen_id', $canteen->id)->with('images')->findOrFail($menuId);

        return view('owner-menu-edit', compact('canteen', 'menu'));
    }

    public function updateMenuDetails(Request $request, int $menuId)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $menu = Menu::where('canteen_id', $canteen->id)->with('images')->findOrFail($menuId);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'category' => 'required|in:Main Meals,Snacks,Drinks',
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:500|max:1000000',
            'stock' => 'required|integer|min:0|max:9999',
            'images' => 'nullable|array|max:3',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'integer',
            'cover_image_id' => 'nullable|integer',
        ]);

        $removeIds = collect($validated['remove_images'] ?? [])->map(fn ($id) => (int) $id);
        $newFiles = $request->file('images', []);
        $remaining = $menu->images->whereNotIn('id', $removeIds)->count();

        if ($remaining + count($newFiles) > 3) {
            return back()->withErrors([
                'images' => 'A menu can have at most 3 photos. Remove more existing photos first.',
            ])->withInput();
        }

        $oldStock = $menu->stock;

        DB::transaction(function () use ($menu, $validated, $removeIds, $newFiles) {
            foreach ($menu->images->whereIn('id', $removeIds) as $image) {
                ImageUploader::deleteManaged($image->path);
                $image->delete();
            }

            $nextOrder = (int) $menu->images()->max('sort_order') + 1;

            foreach ($newFiles as $file) {
                $path = ImageUploader::store($file, 'images/menus/uploads', $validated['name']);
                $menu->images()->create([
                    'path' => $path,
                    'sort_order' => $nextOrder++,
                ]);
            }

            $menu->refresh()->load('images');
            $cover = $menu->images->firstWhere('id', (int) ($validated['cover_image_id'] ?? 0))
                ?? $menu->images->first();

            $menu->update([
                'name' => $validated['name'],
                'category' => $validated['category'],
                'description' => $validated['description'] ?? '',
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'is_available' => $validated['stock'] > 0,
                'image_url' => $cover?->path,
            ]);
        });

        if ($oldStock !== (int) $validated['stock']) {
            StockMovement::create([
                'menu_id' => $menu->id,
                'type' => 'manual',
                'change' => (int) $validated['stock'] - $oldStock,
                'stock_after' => (int) $validated['stock'],
                'note' => 'Stock adjusted from the full menu editor.',
            ]);
        }

        return redirect()->route('owner.menus.edit', $menu->id)
            ->with('status', '"' . $menu->name . '" details and photos were updated.');
    }

    public function updateMenu(Request $request, int $menuId)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $validated = $request->validate([
            'price' => 'required|numeric|min:500|max:1000000',
            'stock' => 'required|integer|min:0|max:9999',
        ]);

        $menu = Menu::where('canteen_id', $canteen->id)->findOrFail($menuId);
        $oldStock = $menu->stock;

        $menu->update([
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'is_available' => $validated['stock'] > 0,
        ]);

        if ($oldStock !== (int) $validated['stock']) {
            StockMovement::create([
                'menu_id' => $menu->id,
                'type' => 'manual',
                'change' => (int) $validated['stock'] - $oldStock,
                'stock_after' => (int) $validated['stock'],
                'note' => 'Quick stock adjustment from the menu card.',
            ]);
        }

        $stockNote = $validated['stock'] > 0
            ? $validated['stock'] . ' portion(s) in stock.'
            : 'marked as sold out (Habis).';

        return back()->with(
            'status',
            '"' . $menu->name . '" updated to Rp ' . number_format($validated['price'], 0, ',', '.') . ' and ' . $stockNote
        );
    }

    public function duplicateMenu(int $menuId)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $menu = Menu::where('canteen_id', $canteen->id)->findOrFail($menuId);

        $copy = Menu::create([
            'canteen_id' => $canteen->id,
            'name' => Str::limit($menu->name . ' (Copy)', 120, ''),
            'category' => $menu->category,
            'description' => $menu->description,
            'price' => $menu->price,
            'stock' => 0,
            'is_available' => false,
            'image_url' => null,
        ]);

        StockMovement::create([
            'menu_id' => $copy->id,
            'type' => 'initial',
            'change' => 0,
            'stock_after' => 0,
            'note' => 'Duplicated from ' . $menu->name . '. Add photos and stock before selling.',
        ]);

        return redirect()->route('owner.menus.edit', $copy->id)
            ->with('status', '"' . $copy->name . '" created. Add photos and stock before publishing.');
    }

    public function destroyMenu(int $menuId)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $menu = Menu::where('canteen_id', $canteen->id)->findOrFail($menuId);
        $menu->delete();

        return back()->with('status', '"' . $menu->name . '" moved to Trash. You can restore it from the Trash section.');
    }

    public function bulkDestroyMenus(Request $request)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $validated = $request->validate([
            'menu_ids' => ['required', 'array'],
            'menu_ids.*' => ['integer'],
        ]);

        $count = Menu::where('canteen_id', $canteen->id)
            ->whereIn('id', $validated['menu_ids'])
            ->update(['deleted_at' => now()]);

        if ($count === 0) {
            return back()->with('error', 'No matching menus were found to delete.');
        }

        return back()->with('status', $count . ' menu' . ($count === 1 ? '' : 's') . ' moved to Trash.');
    }

    public function restoreMenu(int $menuId)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $menu = Menu::onlyTrashed()->where('canteen_id', $canteen->id)->findOrFail($menuId);
        $menu->restore();

        return back()->with('status', '"' . $menu->name . '" restored from Trash.');
    }

    public function bulkRestoreMenus(Request $request)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $validated = $request->validate([
            'menu_ids' => ['required', 'array'],
            'menu_ids.*' => ['integer'],
        ]);

        $count = Menu::onlyTrashed()
            ->where('canteen_id', $canteen->id)
            ->whereIn('id', $validated['menu_ids'])
            ->restore();

        return back()->with('status', $count . ' menu' . ($count === 1 ? '' : 's') . ' restored from Trash.');
    }

    public function forceDeleteMenu(int $menuId)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $menu = Menu::onlyTrashed()->where('canteen_id', $canteen->id)->with('images')->findOrFail($menuId);
        $name = $menu->name;
        $this->deleteMenuImages($menu);
        $menu->forceDelete();

        return back()->with('status', '"' . $name . '" permanently deleted.');
    }

    public function bulkForceDeleteMenus(Request $request)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $validated = $request->validate([
            'menu_ids' => ['required', 'array'],
            'menu_ids.*' => ['integer'],
        ]);

        $menus = Menu::onlyTrashed()
            ->where('canteen_id', $canteen->id)
            ->whereIn('id', $validated['menu_ids'])
            ->with('images')
            ->get();

        foreach ($menus as $menu) {
            $this->deleteMenuImages($menu);
            $menu->forceDelete();
        }

        return back()->with('status', $menus->count() . ' menu' . ($menus->count() === 1 ? '' : 's') . ' permanently deleted.');
    }

    private function deleteMenuImages(Menu $menu): void
    {
        $paths = $menu->images->pluck('path')
            ->push($menu->image_url)
            ->filter()
            ->unique();

        foreach ($paths as $path) {
            ImageUploader::deleteManaged($path);
        }
    }

    public function updateOrderStatus(Request $request, int $orderId)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $validated = $request->validate([
            'status' => 'required|in:Pending,Preparing,Ready,Completed,Cancelled',
            'cancelled_reason' => 'nullable|string|max:255',
        ]);

        $order = Order::with('items')->where('canteen_id', $canteen->id)->findOrFail($orderId);
        $newStatus = $validated['status'];

        if ($order->status === $newStatus) {
            return back()->with('status', 'Order ' . $order->order_code . ' is already ' . $newStatus . '.');
        }

        if (in_array($order->status, ['Cancelled', 'Completed'], true)) {
            return back()->with('error', 'Completed or cancelled orders cannot be reopened.');
        }

        $oldStatus = $order->status;

        DB::transaction(function () use ($order, $oldStatus, $newStatus, $validated) {
            $updates = [
                'status' => $newStatus,
                'status_updated_at' => now(),
            ];

            if ($newStatus === 'Cancelled') {
                $updates['cancelled_at'] = now();
                $updates['cancelled_reason'] = $validated['cancelled_reason'] ?? 'Cancelled by canteen owner.';

                foreach ($order->items as $item) {
                    $menu = Menu::withTrashed()->lockForUpdate()->find($item->menu_id);

                    if (!$menu) {
                        continue;
                    }

                    $menu->stock = $menu->stock + $item->qty;
                    $menu->is_available = true;

                    if ($menu->trashed()) {
                        $menu->is_available = false;
                    }

                    $menu->save();

                    StockMovement::create([
                        'menu_id' => $menu->id,
                        'order_id' => $order->id,
                        'type' => 'cancel',
                        'change' => $item->qty,
                        'stock_after' => $menu->stock,
                        'note' => 'Stock restored after order ' . $order->order_code . ' was cancelled.',
                    ]);
                }
            }

            if ($newStatus === 'Completed') {
                $updates['completed_at'] = now();
            }

            $order->update($updates);

            OrderStatusEvent::create([
                'order_id' => $order->id,
                'status' => $newStatus,
                'note' => $newStatus === 'Cancelled'
                    ? ($validated['cancelled_reason'] ?? 'Cancelled by canteen owner.')
                    : 'Status changed from ' . $oldStatus . ' to ' . $newStatus . '.',
            ]);
        });

        return back()->with('status', 'Order ' . $order->order_code . ' updated to ' . $newStatus . '.');
    }

    public function updatePaymentStatus(Request $request, int $orderId)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $validated = $request->validate([
            'payment_status' => 'required|in:unpaid,pending_verification,paid,refunded',
        ]);

        $order = Order::where('canteen_id', $canteen->id)->findOrFail($orderId);
        $oldStatus = $order->payment_status;

        $order->update([
            'payment_status' => $validated['payment_status'],
            'paid_at' => $validated['payment_status'] === 'paid' ? now() : $order->paid_at,
            'status_updated_at' => now(),
        ]);

        OrderStatusEvent::create([
            'order_id' => $order->id,
            'status' => $order->status,
            'note' => 'Payment status changed from ' . $oldStatus . ' to ' . $validated['payment_status'] . '.',
        ]);

        return back()->with('status', 'Payment for ' . $order->order_code . ' updated to ' . $validated['payment_status'] . '.');
    }

    public function ordersFeed()
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return response()->json(['authenticated' => false], 401);
        }

        $pending = Order::where('canteen_id', $canteen->id)->where('status', 'Pending')->count();
        $latest = Order::where('canteen_id', $canteen->id)->latest('id')->first(['id', 'order_code', 'created_at', 'updated_at']);
        $unpaid = Order::where('canteen_id', $canteen->id)->where('payment_status', 'pending_verification')->count();

        return response()->json([
            'authenticated' => true,
            'pending_count' => $pending,
            'pending_payment_count' => $unpaid,
            'latest_id' => $latest?->id,
            'latest_code' => $latest?->order_code,
            'signature' => md5($pending . '|' . $unpaid . '|' . $latest?->id . '|' . optional($latest?->updated_at)->timestamp),
        ]);
    }

    public function reports(Request $request)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        [$from, $to] = $this->reportRange($request);
        $report = $this->buildReport($canteen, $from, $to);

        return view('owner-reports', array_merge(compact('canteen', 'from', 'to'), $report));
    }

    public function exportReport(Request $request): StreamedResponse
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            abort(403);
        }

        [$from, $to] = $this->reportRange($request);

        $orders = Order::where('canteen_id', $canteen->id)
            ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->with('items')
            ->latest()
            ->get();

        $filename = 'campusbites-' . $canteen->slug . '-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['Order code', 'Date', 'Student', 'NIM', 'Status', 'Payment', 'Pickup', 'Items', 'Total']);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_code,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->student_name,
                    $order->student_id_number,
                    $order->status,
                    $order->payment_status,
                    $order->pickup_time,
                    $order->items->map(fn ($item) => $item->menu_name . ' x' . $item->qty)->implode('; '),
                    number_format((float) $order->total_price, 2, '.', ''),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function updateReview(Request $request, int $ratingId)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $validated = $request->validate([
            'action' => 'required|in:approve,reject,reply',
            'owner_reply' => 'nullable|string|max:500',
        ]);

        $rating = MenuRating::whereHas('menu', fn ($query) => $query->where('canteen_id', $canteen->id))
            ->findOrFail($ratingId);

        if ($validated['action'] === 'approve') {
            $rating->update(['review_status' => 'approved']);
        } elseif ($validated['action'] === 'reject') {
            $rating->update(['review_status' => 'rejected']);
        } else {
            $rating->update([
                'owner_reply' => $validated['owner_reply'] ?? '',
                'replied_at' => now(),
            ]);
        }

        return back()->with('status', 'Review updated.');
    }

    public function destroyReview(int $ratingId)
    {
        $canteen = $this->ownerCanteen();

        if (!$canteen) {
            return redirect()->route('owner.login');
        }

        $rating = MenuRating::whereHas('menu', fn ($query) => $query->where('canteen_id', $canteen->id))
            ->findOrFail($ratingId);

        if ($rating->photo_path) {
            ImageUploader::deleteManaged($rating->photo_path);
        }

        $rating->delete();

        return back()->with('status', 'Review deleted.');
    }

    private function ownerCanteen(): ?Canteen
    {
        $id = session('owner_canteen_id');

        return $id ? Canteen::find($id) : null;
    }

    /**
     * @return array{0: \Illuminate\Support\Carbon, 1: \Illuminate\Support\Carbon}
     */
    private function reportRange(Request $request): array
    {
        $defaultFrom = now()->startOfMonth();
        $defaultTo = now();

        $from = $request->filled('from')
            ? \Illuminate\Support\Carbon::parse($request->query('from'))->startOfDay()
            : $defaultFrom;
        $to = $request->filled('to')
            ? \Illuminate\Support\Carbon::parse($request->query('to'))->endOfDay()
            : $defaultTo;

        if ($from->greaterThan($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        if ($from->diffInDays($to) > 366) {
            $from = $to->copy()->subDays(366)->startOfDay();
        }

        return [$from, $to];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildReport(Canteen $canteen, $from, $to): array
    {
        $base = Order::where('canteen_id', $canteen->id)
            ->whereBetween('created_at', [$from, $to]);

        $orders = (clone $base)->get();
        $validOrders = $orders->where('status', '!=', 'Cancelled');

        $summary = [
            'revenue' => (float) $validOrders->sum('total_price'),
            'orders' => $orders->count(),
            'completed' => $orders->where('status', 'Completed')->count(),
            'cancelled' => $orders->where('status', 'Cancelled')->count(),
            'average' => $validOrders->count() > 0 ? (float) $validOrders->avg('total_price') : 0,
        ];

        $paidRevenue = (float) $validOrders->where('payment_status', 'paid')->sum('total_price');
        $unpaidCount = $validOrders->where('payment_status', 'unpaid')->count();
        $verificationCount = $validOrders->where('payment_status', 'pending_verification')->count();

        $daily = (clone $base)
            ->where('status', '!=', 'Cancelled')
            ->selectRaw('DATE(created_at) as day, count(*) as orders, sum(total_price) as revenue')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $topMenus = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.canteen_id', $canteen->id)
            ->where('orders.status', '!=', 'Cancelled')
            ->whereBetween('orders.created_at', [$from, $to])
            ->selectRaw('order_items.menu_name, sum(order_items.qty) as qty, sum(order_items.subtotal) as revenue')
            ->groupBy('order_items.menu_name')
            ->orderByDesc('qty')
            ->take(8)
            ->get();

        $paymentBreakdown = $validOrders->groupBy('payment_status')->map->count();

        $lowStock = Menu::where('canteen_id', $canteen->id)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        return compact(
            'summary',
            'paidRevenue',
            'unpaidCount',
            'verificationCount',
            'daily',
            'topMenus',
            'paymentBreakdown',
            'lowStock'
        );
    }
}
