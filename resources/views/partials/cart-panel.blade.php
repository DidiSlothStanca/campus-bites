                <div class="cart-header">
                    <h2><i class="fa-solid fa-basket-shopping" aria-hidden="true"></i> Your cart</h2>
                    @if (!empty($cart))
                        <form action="{{ route('cart.clear') }}" method="POST" data-cart-form>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link-danger">
                                <i class="fa-regular fa-trash-can" aria-hidden="true"></i> Clear
                            </button>
                        </form>
                    @endif
                </div>

                <div class="cart-mode">
                    <i class="fa-solid {{ $orderType === 'take_away' ? 'fa-bag-shopping' : 'fa-utensils' }}" aria-hidden="true"></i>
                    <span>{{ $orderType === 'take_away' ? 'Take away — packed at the stall' : 'Dine in — eat at the canteen' }}</span>
                </div>

                @forelse ($cart as $item)
                    @php
                        $stock = $cartStock[$item['menu_id']] ?? null;
                        $atStockLimit = $stock !== null && $item['qty'] >= $stock;
                        $stockTone = $stock === null || $stock <= 0 ? 'is-empty' : ($stock <= 5 ? 'is-low' : '');
                    @endphp
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-name">{{ $item['name'] }}</div>
                            <div class="cart-item-canteen">{{ $item['canteen_name'] }}</div>
                            <div class="cart-item-price mono">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</div>
                            <span class="cart-item-stock {{ $stockTone }}">
                                @if ($stock === null)
                                    Menu unavailable
                                @elseif ($stock <= 0)
                                    Sold out — remove before checkout
                                @else
                                    {{ $stock }} porsi left
                                @endif
                            </span>
                        </div>

                        <div class="qty-controls">
                            <form action="{{ route('cart.update', $item['menu_id']) }}" method="POST" data-cart-form>
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="action" value="decrease">
                                <button type="submit" class="qty-btn" aria-label="Decrease quantity">
                                    <i class="fa-solid fa-minus" aria-hidden="true"></i>
                                </button>
                            </form>
                            <span class="qty-value">{{ $item['qty'] }}</span>
                            <form action="{{ route('cart.update', $item['menu_id']) }}" method="POST" data-cart-form>
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="action" value="increase">
                                <button type="submit" class="qty-btn" aria-label="Increase quantity" {{ $atStockLimit ? 'disabled' : '' }}>
                                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="cart-empty">
                        <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>
                        <strong>Your cart is empty</strong>
                        Pick something from the menu to get started.
                    </div>
                @endforelse

                @if (!empty($cart))
                    @if ($cartHasIssue)
                        <div class="cart-warning">
                            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                            <span>Some quantities exceed today&rsquo;s stock. Reduce them before checkout.</span>
                        </div>
                    @endif

                    <div class="cart-total">
                        <div class="total-row">
                            <span>Total</span>
                            <span class="mono">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-block">
                            Continue to checkout
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                @endif
