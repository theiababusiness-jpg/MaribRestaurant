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
            <div style="min-width:0;">
                <strong style="color:var(--text);">{{ FrontLang::db($item['name'] ?? '', $item['name_en'] ?? null) }}</strong>
                @if(!empty($item['options']) && is_array($item['options']))
                    <div style="font-size:12.5px; opacity:.75; color:var(--text);">
                        {{ collect($item['options'])->map(fn ($opt) => FrontLang::db($opt['name'] ?? '', $opt['name_en'] ?? null))->filter()->implode('، ') }}
                    </div>
                @endif
                <div style="color:var(--primary-color); font-weight:800; margin-top:2px;">
                    {{ number_format((float) ($item['final_price'] ?? 0), 2) }} {{ $currencyLabel }}
                </div>
            </div>

            <div style="display:flex; align-items:center; gap:8px; flex:0 0 auto;">
                <form class="js-cart-action" method="POST" action="{{ route('cart.dec', $index) }}">
                    @csrf
                    <button type="submit" class="wa-cart-qty-btn" aria-label="Decrease">−</button>
                </form>
                <strong style="color:var(--text); min-width:20px; text-align:center;">{{ (int) ($item['qty'] ?? 1) }}</strong>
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
