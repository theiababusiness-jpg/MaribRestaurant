@php
    use App\Support\FrontLang;
@endphp

@if(empty($cart))
    <p class="dark-text" style="text-align:center; opacity:.75; padding:18px 0;">
        {{ FrontLang::t('السلة فارغة حاليًا.', 'Your cart is currently empty.') }}
    </p>
@else
    @foreach($cart as $index => $item)
        <div class="wa-cart-item">
            <div class="wa-cart-item__media">
                @if(!empty($item['image_path']))
                    <img src="{{ asset($item['image_path']) }}" alt="{{ FrontLang::db($item['name'] ?? '', $item['name_en'] ?? null) }}" loading="lazy" onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'200\'><rect width=\'100%25\' height=\'100%25\' fill=\'%23e5dbe5\'/><text x=\'50%25\' y=\'56%25\' font-size=\'52\' text-anchor=\'middle\'>🍽️</text></svg>'">
                @else
                    <div class="wa-cart-item__placeholder" aria-hidden="true">🍽️</div>
                @endif
            </div>

            <div class="wa-cart-item__body">
                <strong class="wa-cart-item__name">{{ FrontLang::db($item['name'] ?? '', $item['name_en'] ?? null) }}</strong>
                @if(!empty($item['options']) && is_array($item['options']))
                    <div class="wa-cart-item__options">
                        {{ collect($item['options'])->map(fn ($opt) => FrontLang::db($opt['name'] ?? '', $opt['name_en'] ?? null))->filter()->implode(' • ') }}
                    </div>
                @endif
                <div class="wa-cart-item__price">
                    {{ number_format((float) ($item['final_price'] ?? 0), 2) }} {{ $currencyLabel }}
                </div>
            </div>

            <div class="wa-cart-item__controls">
                <form class="js-cart-action" method="POST" action="{{ route('cart.dec', $index) }}">
                    @csrf
                    <button type="submit" class="wa-cart-qty-btn" aria-label="Decrease">−</button>
                </form>
                <strong class="wa-cart-item__qty">{{ (int) ($item['qty'] ?? 1) }}</strong>
                <form class="js-cart-action" method="POST" action="{{ route('cart.inc', $index) }}">
                    @csrf
                    <button type="submit" class="wa-cart-qty-btn" aria-label="Increase">+</button>
                </form>
                <form class="js-cart-action" method="POST" action="{{ route('cart.remove', $index) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="wa-cart-remove" aria-label="Remove">✕</button>
                </form>
            </div>
        </div>
    @endforeach
@endif
