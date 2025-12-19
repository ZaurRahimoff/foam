@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="mt-3">
        <div class="row">
            <div class="col-lg-6 col-sm-12">
                <h2>Tövsiyə olunanlar</h2>
            </div>
        </div>
        <div class="row mt-3">
            @foreach( $items as $product )
            <div class="col-lg-3 col-sm-6">
                <div class="product p-4">
                    @if( $product->product->stock > 0 )
                    <img src="{{ $product->product->image ?? '' }}" alt="" class="mb-3" route="{{ route('web.product.read', ['product_id' => $product->product->id]) }}">
                    @else
                    <img src="{{ $product->product->image ?? '' }}" alt="" class="mb-3 deactive-image" route="{{ route('web.product.read', ['product_id' => $product->product->id]) }}">
                    @endif
                    <div class="product-actions">
                        <button class="add-favorite" route="{{ route('web.account.favorite.add', ['product_id' => $product->product->id]) }}"><i class="fa fa-heart-o"></i></button>
                        <button class="product-button-short" route="{{ route('web.cart.add', ['product_id' => $product->product->id]) }}"><i class="fa fa-shopping-bag"></i></button>
                        <button><i class="fa fa-eye"></i></button>
                    </div>
                    <div class="product-body">
                        <div class="product-stars mb-2">
                            <span class="product-star-active">
                                <i class="fa fa-star"></i>
                            </span>
                            <span class="product-star-active">
                                <i class="fa fa-star"></i>
                            </span>
                            <span class="product-star-active">
                                <i class="fa fa-star"></i>
                            </span>
                            <span class="product-star-active">
                                <i class="fa fa-star"></i>
                            </span>
                            <span class="product-star-deactive">
                                <i class="fa fa-star"></i>
                            </span>
                        </div>
                        <a href="{{ route('web.product.read', ['product_id' => $product->product->id]) }}">
                            {{ $product->product->title }}
                        </a>
                        <div class="product-stock">
                            @if( $product->product->stock > 0 )
                            <a class="stock-state-success"><i class="fa fa-circle"></i> Mövcuddur</a>
                            @else
                            <a class="stock-state-fail"><i class="fa fa-circle"></i> Mövcud deyil</a>
                            @endif
                            <a class="product-art">Art: {{ $product->product->part_code }}</a>
                        </div>
                        <div class="row align-items-center justify-content-between product-foot-detail">
                            @if( !is_null($product->product->discounted_price) )
                            <span class="product-price">{{ $product->product->sale_price }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px"></span>
                            @else
                            <span class="product-price">{{ $product->product->sale_price }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px"></span>
                            @endif
                            @if ( $product->product->stock > 0 )
                            <button 
                                class="product-button" 
                                route="{{ route('web.cart.add', ['product_id' => $product->product->id]) }}"
                            >
                                <i class="fa fa-shopping-bag"></i>
                            </button>
                            @endif
                        </div>
                        @if( !is_null($product->product->discounted_price) )
                        <div class="row">
                            <span class="discount_price">
                                -{{ round(100 - (($product->product->discounted_price * 100) /  $product->product->sale_price), 2) }}%
                            </span> <del class="sale_price">{{ $product->product->sale_price }}</del>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4 mb-4 text-center">
            <a href="{{ route('web.product.index') }}" class="product-all">Hamisina bax</a>
        </div>
    </section>
</div>
@endsection