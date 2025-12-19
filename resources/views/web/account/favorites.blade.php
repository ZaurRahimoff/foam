@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="mt-3">
        <div class="row">
            <div class="col-6">
                <h2>Məhsullar</h2>
            </div>
        </div>
        <div class="row mt-3">
            @foreach( $items->favorites as $product )
            <div class="col-lg-3 col-sm-6">
                <div class="product p-4">
                    <img src="{{ $product->product->image ?? '' }}" alt="" class="mb-3" route="{{ route('web.product.read', ['product_id' => $product->product->id]) }}">
                    <div class="product-actions">
                        <button class="drop-favorite" route="{{ route('web.account.favorite.drop', ['product_id' => $product->product->id]) }}"><i class="fa fa-heart"></i></button>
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
                        <div class="row align-items-center justify-content-between p-3">
                            <span class="product-price">{{ $product->product->sale_price }} AZN</span>
                            <button 
                                class="product-button" 
                                route="{{ route('web.cart.add', ['product_id' => $product->product->id]) }}"
                            >
                                <i class="fa fa-shopping-bag"></i>
                            </button>
                        </div>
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