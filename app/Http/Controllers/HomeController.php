<?php

namespace App\Http\Controllers;

use App\Models\Canteen;
use App\Models\Favorite;
use App\Models\Menu;
use App\Models\MenuRating;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $canteens = Canteen::orderBy('id')->get();

        $selectedSlug = $request->query('canteen');
        $allCanteens = $selectedSlug === 'all';
        $selectedCanteen = $allCanteens
            ? null
            : ($canteens->firstWhere('slug', $selectedSlug) ?? $canteens->first());

        $selectedCategory = $request->query('category', 'All');
        if (!in_array($selectedCategory, ['All', 'Main Meals', 'Snacks', 'Drinks'], true)) {
            $selectedCategory = 'All';
        }

        $search = trim((string) $request->query('q', ''));
        $search = mb_substr($search, 0, 80);

        $sort = $request->query('sort', 'best_selling');
        if (!in_array($sort, ['best_selling', 'price_low', 'price_high'], true)) {
            $sort = 'best_selling';
        }

        $favoriteToken = $this->favoriteToken($request);
        $favoriteIds = Favorite::where('token', $favoriteToken)->pluck('menu_id')->all();
        $showFavorites = $request->boolean('favorites');

        $menusQuery = $allCanteens || !$selectedCanteen
            ? Menu::query()
            : $selectedCanteen->menus();

        $menusQuery->with(['canteen', 'images']);

        if ($selectedCategory !== 'All') {
            $menusQuery->where('category', $selectedCategory);
        }

        if ($search !== '') {
            $menusQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhereHas('canteen', fn ($canteenQuery) => $canteenQuery->where('name', 'like', '%' . $search . '%'));
            });
        }

        if ($showFavorites) {
            $favoriteIds
                ? $menusQuery->whereIn('id', $favoriteIds)
                : $menusQuery->whereRaw('1 = 0');
        }

        $menusQuery
            ->withSum('orderItems as sold_count', 'qty')
            ->withAvg('ratings as average_rating', 'rating')
            ->withCount('ratings');

        $menus = match ($sort) {
            'price_low' => $menusQuery->orderBy('price')->orderBy('id'),
            'price_high' => $menusQuery->orderByDesc('price')->orderBy('id'),
            default => $allCanteens
                ? $menusQuery->orderByDesc('sold_count')->orderBy('name')->orderBy('canteen_id')->orderBy('id')
                : $menusQuery->orderByDesc('sold_count')->orderBy('id'),
        };

        $menus = $menus->paginate(9)->withQueryString();

        $userRatings = $this->userRatings($request, $menus->getCollection()->pluck('id')->all());
        $reviewsByMenu = $this->reviewsByMenu($menus->getCollection()->pluck('id')->all());
        $cartData = $this->cartData($request);

        return view('home', array_merge([
            'canteens' => $canteens,
            'selectedCanteen' => $selectedCanteen,
            'allCanteens' => $allCanteens,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
            'sort' => $sort,
            'menus' => $menus,
            'userRatings' => $userRatings,
            'reviewsByMenu' => $reviewsByMenu,
            'favoriteIds' => $favoriteIds,
            'showFavorites' => $showFavorites,
        ], $cartData));
    }

    public function showCanteen(Canteen $canteen)
    {
        $menus = $canteen->menus()
            ->with(['canteen', 'images'])
            ->withSum('orderItems as sold_count', 'qty')
            ->withAvg('ratings as average_rating', 'rating')
            ->withCount('ratings')
            ->orderByDesc('sold_count')
            ->orderBy('name')
            ->paginate(9);

        $reviewsByMenu = $this->reviewsByMenu($menus->getCollection()->pluck('id')->all());
        $favoriteToken = $this->favoriteToken(request());
        $favoriteIds = Favorite::where('token', $favoriteToken)->pluck('menu_id')->all();
        $cartData = $this->cartData(request());

        $ratingAverage = round((float) MenuRating::whereHas(
            'menu',
            fn ($query) => $query->where('canteen_id', $canteen->id)
        )->avg('rating'), 1);

        $ratingCount = MenuRating::whereHas(
            'menu',
            fn ($query) => $query->where('canteen_id', $canteen->id)
        )->count();

        return view('canteen-detail', array_merge(compact(
            'canteen',
            'menus',
            'reviewsByMenu',
            'favoriteIds',
            'ratingAverage',
            'ratingCount'
        ), $cartData));
    }

    public function setOrderType(Request $request)
    {
        $validated = $request->validate([
            'order_type' => 'required|in:dine_in,take_away',
        ]);

        session(['order_type' => $validated['order_type']]);

        return back();
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
        ]);

        $menu = Menu::with('canteen')->findOrFail($validated['menu_id']);
        $cart = session('cart', []);
        $inCart = $cart[$menu->id]['qty'] ?? 0;

        if (!$menu->canteen->is_open) {
            $message = $menu->canteen->name . ' is currently closed. Please order again when the stall reopens.';

            if ($request->expectsJson()) {
                return $this->cartJsonResponse($request, [
                    'ok' => false,
                    'message' => $message,
                    'type' => 'error',
                    'menu_states' => [$this->menuState($menu, $cart)],
                ], 422);
            }

            return back()->with('error', $message);
        }

        if ($menu->stock <= 0) {
            $message = '"' . $menu->name . '" is sold out for now. Please pick another menu.';

            if ($request->expectsJson()) {
                return $this->cartJsonResponse($request, [
                    'ok' => false,
                    'message' => $message,
                    'type' => 'error',
                    'menu_states' => [$this->menuState($menu, $cart)],
                ], 422);
            }

            return back()->with('error', $message);
        }

        if ($inCart >= $menu->stock) {
            $message = 'Only ' . $menu->stock . ' portion(s) of "' . $menu->name . '" are available, and they are already in your cart.';

            if ($request->expectsJson()) {
                return $this->cartJsonResponse($request, [
                    'ok' => false,
                    'message' => $message,
                    'type' => 'error',
                    'menu_states' => [$this->menuState($menu, $cart)],
                ], 422);
            }

            return back()->with('error', $message);
        }

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['qty'] += 1;
        } else {
            $cart[$menu->id] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => (float) $menu->price,
                'canteen_id' => $menu->canteen_id,
                'canteen_name' => $menu->canteen->name,
                'qty' => 1,
            ];
        }

        session(['cart' => $cart]);

        $message = 'Added "' . $menu->name . '" from ' . $menu->canteen->name . ' to your cart.';

        if ($request->expectsJson()) {
            return $this->cartJsonResponse($request, [
                'message' => $message,
                'type' => 'success',
                'menu_states' => [$this->menuState($menu, $cart)],
            ]);
        }

        return back()->with('status', $message);
    }

    public function updateCartQty(Request $request, int $menuId)
    {
        $cart = session('cart', []);
        $menu = Menu::with('canteen')->find($menuId);
        $message = null;

        if (isset($cart[$menuId])) {
            if ($request->input('action') === 'increase') {
                if (!$menu) {
                    unset($cart[$menuId]);
                } elseif (!$menu->canteen->is_open) {
                    $message = $menu->canteen->name . ' is closed, so this item cannot be increased.';

                    if ($request->expectsJson()) {
                        return $this->cartJsonResponse($request, [
                            'ok' => false,
                            'message' => $message,
                            'type' => 'error',
                            'menu_states' => [$this->menuState($menu, $cart)],
                        ], 422);
                    }

                    return back()->with('error', $message);
                } elseif ($cart[$menuId]['qty'] >= $menu->stock) {
                    $message = 'Stock limit reached. Only ' . $menu->stock . ' portion(s) of "' . $menu->name . '" are available.';

                    if ($request->expectsJson()) {
                        return $this->cartJsonResponse($request, [
                            'ok' => false,
                            'message' => $message,
                            'type' => 'error',
                            'menu_states' => [$this->menuState($menu, $cart)],
                        ], 422);
                    }

                    return back()->with('error', $message);
                } else {
                    $cart[$menuId]['qty'] += 1;
                }
            } elseif ($request->input('action') === 'decrease') {
                $cart[$menuId]['qty'] -= 1;
                if ($cart[$menuId]['qty'] <= 0) {
                    unset($cart[$menuId]);
                }
            }
        }

        session(['cart' => $cart]);

        if ($request->expectsJson()) {
            return $this->cartJsonResponse($request, [
                'menu_states' => $menu ? [$this->menuState($menu, $cart)] : [],
            ]);
        }

        return back();
    }

    public function clearCart(Request $request)
    {
        $cart = session('cart', []);
        $affectedIds = array_keys($cart);

        session()->forget('cart');

        if ($request->expectsJson()) {
            $states = Menu::whereIn('id', $affectedIds)->get()
                ->map(fn (Menu $menu) => $this->menuState($menu, []))
                ->values()
                ->all();

            return $this->cartJsonResponse($request, [
                'message' => 'Cart cleared.',
                'type' => 'success',
                'menu_states' => $states,
            ]);
        }

        return back()->with('status', 'Cart cleared.');
    }

    public function rateMenu(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        $token = $this->ratingToken($request);
        $student = session('student_user');
        $rating = MenuRating::firstOrNew([
            'menu_id' => $menu->id,
            'rater_token' => hash('sha256', $token),
        ]);

        $rating->rating = $validated['rating'];
        $rating->reviewer_name = $student['name'] ?? 'Student';

        if (!$rating->exists || (!$rating->comment && !$rating->photo_path)) {
            $rating->review_status = 'approved';
        }

        $rating->save();

        $average = round((float) $menu->ratings()->avg('rating'), 1);
        $count = $menu->ratings()->count();
        $message = 'Thanks! You rated "' . $menu->name . '" ' . $validated['rating'] . ' out of 5.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'average' => $average,
                'count' => $count,
                'user_rating' => $validated['rating'],
            ]);
        }

        return back()->with('status', $message);
    }

    public function submitReview(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:600'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $token = $this->ratingToken($request);
        $student = session('student_user');
        $rating = MenuRating::firstOrNew([
            'menu_id' => $menu->id,
            'rater_token' => hash('sha256', $token),
        ]);

        $photoPath = $rating->photo_path;

        if ($request->hasFile('photo')) {
            if ($photoPath) {
                ImageUploader::deleteManaged($photoPath);
            }

            $photoPath = ImageUploader::store(
                $request->file('photo'),
                'images/reviews',
                'review-' . $menu->id,
                1400
            );
        }

        $rating->fill([
            'rating' => $validated['rating'],
            'reviewer_name' => $student['name'] ?? 'Student',
            'comment' => $validated['comment'],
            'photo_path' => $photoPath,
            'review_status' => 'pending',
        ]);
        $rating->save();

        $message = 'Review submitted. It will appear after the canteen owner approves it.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'status' => 'pending',
            ]);
        }

        return back()->with('status', $message);
    }

    public function toggleFavorite(Request $request, Menu $menu)
    {
        $token = $this->favoriteToken($request);
        $favorite = Favorite::where('menu_id', $menu->id)->where('token', $token)->first();
        $isFavorite = false;

        if ($favorite) {
            $favorite->delete();
            $message = '"' . $menu->name . '" removed from favorites.';
        } else {
            Favorite::create(['menu_id' => $menu->id, 'token' => $token]);
            $isFavorite = true;
            $message = '"' . $menu->name . '" saved to favorites.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'favorite' => $isFavorite,
                'message' => $message,
                'count' => Favorite::where('token', $token)->count(),
            ]);
        }

        return back()->with('status', $message);
    }

    /**
     * @param  array<int, int>  $menuIds
     */
    private function reviewsByMenu(array $menuIds)
    {
        if (empty($menuIds)) {
            return collect();
        }

        return MenuRating::query()
            ->whereIn('menu_id', $menuIds)
            ->where('review_status', 'approved')
            ->where(function ($query) {
                $query->whereNotNull('comment')->orWhereNotNull('photo_path');
            })
            ->latest()
            ->get()
            ->groupBy('menu_id');
    }

    /**
     * @param  array<int, int>  $menuIds
     */
    private function userRatings(Request $request, array $menuIds)
    {
        $token = $request->session()->get('rating_token');

        if (!$token || empty($menuIds)) {
            return collect();
        }

        return MenuRating::query()
            ->whereIn('menu_id', $menuIds)
            ->where('rater_token', hash('sha256', $token))
            ->pluck('rating', 'menu_id');
    }

    private function ratingToken(Request $request): string
    {
        $token = $request->session()->get('rating_token');

        if (!$token) {
            $token = Str::random(40);
            $request->session()->put('rating_token', $token);
        }

        return $token;
    }

    private function favoriteToken(Request $request): string
    {
        $token = $request->session()->get('favorite_token');

        if (!$token) {
            $token = Str::random(40);
            $request->session()->put('favorite_token', $token);
        }

        return $token;
    }

    /**
     * @return array<string, mixed>
     */
    private function cartData(Request $request): array
    {
        $orderType = session('order_type', 'dine_in');
        $cart = session('cart', []);
        $cartStock = Menu::whereIn('id', array_keys($cart))->pluck('stock', 'id');
        $cartHasIssue = collect($cart)->contains(
            fn ($item) => ($cartStock[$item['menu_id']] ?? 0) < $item['qty']
        );

        $totalAmount = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);
        $totalItems = collect($cart)->sum('qty');

        return compact(
            'orderType',
            'cart',
            'cartStock',
            'cartHasIssue',
            'totalAmount',
            'totalItems'
        );
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function cartJsonResponse(Request $request, array $extra = [], int $status = 200)
    {
        $data = $this->cartData($request);
        $html = view('partials.cart-panel', $data)->render();

        return response()->json(array_merge([
            'ok' => true,
            'cart_html' => $html,
            'item_count' => $data['totalItems'],
            'menu_states' => [],
        ], $extra), $status);
    }

    /**
     * @param  array<string, mixed>  $cart
     * @return array<string, mixed>
     */
    private function menuState(Menu $menu, array $cart): array
    {
        $inCart = (int) ($cart[$menu->id]['qty'] ?? 0);

        return [
            'menu_id' => $menu->id,
            'stock' => (int) $menu->stock,
            'in_cart' => $inCart,
            'sold_out' => $menu->stock <= 0,
            'at_limit' => $menu->stock > 0 && $inCart >= $menu->stock,
            'canteen_open' => (bool) $menu->canteen?->is_open,
        ];
    }
}
