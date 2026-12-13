@extends('layouts.app')

@php
    use App\Support\FrontLang;
@endphp

@section('content')
<div style="max-width:900px; margin:0 auto; display:grid; gap:14px;">
    <div class="card dark-card">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title dark-text" style="margin:0;">{{ FrontLang::t('تفاصيل الطلب', 'Order Details') }}</h2>
                <p class="page-subtitle dark-text" style="margin:6px 0 0;"><strong dir="ltr">{{ $order->code }}</strong> — {{ optional($order->created_at)->format('Y-m-d H:i') }}</p>
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <form method="POST" action="{{ route('customer.reorder', $order) }}">@csrf<button class="btn dark-btn" type="submit">{{ FrontLang::t('إعادة الطلب', 'Reorder') }}</button></form>
                <a class="btn btn--ghost dark-btn-ghost" href="{{ route('customer.orders') }}">{{ FrontLang::t('طلباتي', 'My Orders') }}</a>
            </div>
        </div>
    </div>

    <div class="card dark-card">
        <div style="display:grid; gap:8px;">
            <div class="dark-text"><strong>{{ FrontLang::t('الحالة', 'Status') }}:</strong> {{ $order->status }}</div>
            <div class="dark-text"><strong>{{ FrontLang::t('الفرع', 'Branch') }}:</strong> {{ $order->branch ? FrontLang::db($order->branch->name, $order->branch->name_en) : '—' }}</div>
            <div class="dark-text"><strong>{{ FrontLang::t('الاستلام', 'Fulfillment') }}:</strong> {{ $order->fulfillment_method }} — {{ $order->payment_method }}{{ $order->payment_provider ? ' ('.$order->payment_provider.')' : '' }}</div>
            @if($order->customer_address)
                <div class="dark-text"><strong>{{ FrontLang::t('العنوان', 'Address') }}:</strong> {{ $order->customer_address }}</div>
            @endif
            @if($order->notes)
                <div class="dark-text"><strong>{{ FrontLang::t('ملاحظات', 'Notes') }}:</strong> {{ $order->notes }}</div>
            @endif
        </div>

        <div style="margin-top:14px; display:grid; gap:8px;">
            @foreach($order->items as $item)
                <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; border:1px solid rgba(127,127,127,.25); border-radius:12px; padding:10px 12px;">
                    <span class="dark-text"><strong>{{ $item->product_name }}</strong> × {{ $item->qty }}</span>
                    <span class="dark-text">{{ number_format((float) $item->line_total, 2) }} {{ $currencyLabel }}</span>
                </div>
            @endforeach
        </div>

        <div style="margin-top:14px; display:grid; gap:6px;">
            <div class="dark-text">{{ FrontLang::t('المجموع الفرعي', 'Subtotal') }}: {{ number_format((float) $order->items_subtotal, 2) }} {{ $currencyLabel }}</div>
            <div class="dark-text">{{ FrontLang::t('التوصيل', 'Delivery') }}: {{ number_format((float) $order->delivery_fee, 2) }} {{ $currencyLabel }}</div>
            @if((float) $order->discount_amount > 0)
                <div class="dark-text">{{ FrontLang::t('خصم الكوبون', 'Coupon discount') }} ({{ $order->coupon_code }}): -{{ number_format((float) $order->discount_amount, 2) }} {{ $currencyLabel }}</div>
            @endif
            <div class="dark-text" style="font-weight:800;">{{ FrontLang::t('الإجمالي', 'Total') }}: {{ number_format((float) $order->total, 2) }} {{ $currencyLabel }}</div>
        </div>
    </div>
</div>
@endsection
