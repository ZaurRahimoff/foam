@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="p-3">
        <div class="row">
            <span class="page-breadcrump">Əsas — Hesabım — Sifarişlərim</span>
        </div>
        <div class="row">
            <h1 class="page-title">Sifarişlərim</h1>
        </div>
    </section>
    <section class="p-3">
        @foreach( $items as $item )
        <details class="order-details">
            @php
            $orderStatus = ['Qəbul olundu', 'Yığılır', 'Çatdırılır', 'Müştəri tərəfdən imtina', 'Mağaza tərəfdən imtina', 'Çatdırıldı'];
            $paymentStatus = ['Reallaşmayan ödəniş', 'Uğurlu ödəniş', 'Uğursuz ödəniş'];
            @endphp
            <summary>
                Sifariş nömrəsi: 31{{ crc32((string) $item->id) }} / {{ (float) $item->total_amount + $item->delivery_amount }} AZN
                (
                    {{ $orderStatus[$item->status] }}
                )
            </summary>
            <table border="1">
                <thead>
                    <tr>
                        <th>
                            ID
                        </th>
                        <th>
                            Məhsul
                        </th>
                        <th>
                            Say
                        </th>
                        <th>
                            Qiymət
                        </th>
                        <th>
                            Bonus
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $bonus = 0;
                    @endphp
                    @foreach( $item->items as $order_item )
                    @php $bonus += ($order_item->bonus ?? 0) @endphp
                    <tr>
                        <td>
                            <img src="{{ $order_item?->product?->image }}" height="30">
                        </td>
                        <td>
                            {{ $order_item?->product->title }}
                        </td>
                        <td>
                            {{ $order_item?->quantity }}
                        </td>
                        <td>
                            {{ $price = ($order_item?->discounted_price ?? $order_item?->price) }}
                        </td>
                        <td>
                            {{ $order_item?->bonus ?? 0 }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="order-details-footer">
                <span>Ümum bonus: {{ $bonus }}</span>
                <br>
                <span>Tarix: {{ $item->updated_at }}</span>
                <br>
                <span>Ödəmə üsulu: {{ $item->payment_type }} @if($item->payment_status) ({{ $paymentStatus[$item->payment_status] }}) @endif</span>
                <br>
                <span>Toplam: {{ $item->total_amount }}</span>
                <br>
                <span>Çatdırılma: {{ $item->delivery_amount }}</span>
            </div>
        </details>
        @endforeach
    </section>
</div>
@endsection