@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="p-3">
        <div class="row">
            <span class="page-breadcrump">Əsas — Səbət</span>
        </div>
        <div class="row">
            <h1 class="page-title">Səbət</h1>
        </div>
        <div class="row">
            <div class="col-lg-9 col-sm-12 pr-3 order_main">
                <div class="cart-items-card">
                    <table border="0">
                        <thead>
                            <tr>
                                <th>Məhsul</th>
                                <th width="20%">Ədəd</th>
                                <th width="12%">Qiymət</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach( $items as $item )
                            <tr class="cart-item" item-id="{{ $item->id }}">
                                <td>
                                    <img src="{{ $item->product->image }}" alt="">
                                    <span>{{ $item->product->title }}</span>
                                </td>
                                <td>
                                    <div class="item-quantity-calculator">
                                        <button class="count-down" route="{{ route('web.cart.down', ['item_id' => $item->id]) }}">-</button>
                                        <div class="item-counter" item-id="{{ $item->id }}">{{ $item->quantity }}</div>
                                        <button class="count-up" route="{{ route('web.cart.up', ['item_id' => $item->id]) }}">+</button>
                                    </div>
                                </td>
                                <td>
                                    @if( auth()->check() && auth()->user()->is_special == 1 )
                                    <span class="item-price" item-id="{{ $item->id }}">{{ $item->product->special_price * $item->quantity }} AZN</span>
                                    @else
                                    <span class="item-price" item-id="{{ $item->id }}">
                                        {{
                                            $item->quantity *
                                            (
                                                auth()->user()->is_special == 1
                                                ? $item->product->special_price
                                                : $item->product->discounted_price ?? $item->product->sale_price
                                                
                                            )
                                        }} AZN
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="item-delete" item-id="{{ $item->id }}" route="{{ route('web.cart.delete', ['item_id' => $item->id]) }}"><i class="fa fa-close"></i></span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-3 col-sm-12 pl-3 order_aside">
                <div class="order-intro">
                    <h3>Sifarişiniz</h3>
                    @php
                    $bonus = 0;
                    $product_count = 0;
                    $price = 0;

                    foreach ( $items as $item ) {
                        $product_count += $item->quantity;
                        

                        if ( auth()->check() && auth()->user()->is_special == 1 ) {
                            $price += (int) $item->quantity * (float) $item->product->special_price;
                        } else {
                            $price += (int) $item->quantity * (auth()->user()->is_special == 1 ? $item->product->special_price : $item->product->discounted_price ?? $item->product->sale_price);
                            $bonus += (int) $item->quantity * (auth()->user()->is_special || !is_null($item->product->discounted_price) ? $item->product->bonus : 0);
                        }
                       
                    }
                    @endphp
                    <div class="order-intro-list">
                        <span class="order-intro-list-param">Məhsullar {{ $product_count }} ədəd</span>
                        <span class="order-intro-list-value">{{ $price }} AZN</span>
                    </div>
                    <div class="order-intro-list">
                        <span class="order-intro-list-param">Bonus</span>
                        <span class="order-intro-list-value">{{ $bonus }} AZN</span>
                    </div>
                    <div class="hr"></div>
                    <div class="order-total">
                        <span>Ümumi</span>
                        <b>{{ $price }} AZN</b>
                    </div>
                    <a href="{{ route('web.order.index') }}" class="order-btn">Sifarişi tamamla</a>
                </div>
            </div>
        </div>
    </section>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        function initCart() {
            let cartCounter = Number($('.cart-counter').text());
            let route = $('.cart-counter').attr('route');

            $.ajax({
                method: 'GET',
                url: route,
                success: function(response) {
                    $('.cart-counter').text(response.data.count)
                    let modalFooter = $('.cart-modal-footer');
                    let emptyCart = $('.empty-cart');

                    if ( response.data.count > 0 ) {
                        modalFooter.css('display', 'initial');
                        emptyCart.css('display', 'none');
                    } else {
                        modalFooter.css('display', 'none');
                        emptyCart.css('display', 'block');
                    }
                    
                }
            });

            let cartProductModal = $('.cart-modal');
            let cartProductsRoute = cartProductModal.attr('route');
            let cartProductList = $('.cart-modal-products');

            $.ajax({
                method: 'GET',
                url: cartProductsRoute,
                success: function(resposne) {
                    cartProductList.html('');
                    
                    for ( item of resposne.data ) {
                        cartProductList.append(`
                            <div class="cart-modal-product">
                                <img src="${item.product.image}">
                                <div>
                                    <a href="#">${item.product.title}</a>
                                    <ul>
                                        <li>
                                            <span>${item.product.special_price ?? item.product.price} AZN x${item.quantity}</span>
                                        </li>
                                        <li>
                                            <span>${ Number(item.product.price) * item.quantity } AZN</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        `);
                    }
                }
            });
        }

        $('.count-up').click(function() {
            let route = $(this).attr('route');

            $.ajax({
                method: 'GET',
                url: route,
                success: function(response) {
                    $(`.item-counter[item-id="${response.id}"]`).text(response.data);
                    initCart();
                    $(`.item-price[item-id="${response.id}"]`).text(`${response.price} AZN`);
                }
            });
        });

        $('.count-down').click(function() {
            let route = $(this).attr('route');

            $.ajax({
                method: 'GET',
                url: route,
                success: function(response) {
                    $(`.item-counter[item-id="${response.id}"]`).text(response.data);
                    initCart();
                    $(`.item-price[item-id="${response.id}"]`).text(`${response.price} AZN`);
                }
            });
        });

        $('.item-delete').click(function() {
            let route = $(this).attr('route');

            $.ajax({
                method: 'GET',
                url: route,
                success: function(response) {
                    $(`.cart-item[item-id="${response.data}"]`).remove();
                    initCart();
                }
            });
        });
    });
</script>
@endsection