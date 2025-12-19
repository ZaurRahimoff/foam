@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="mt-3">
        <div class="row">
            <div class="col-lg-6 col-sm-12">
                @if( request()->has('on_sale') )
                <h2>Endirimli məhsullar</h2>
                @else
                    @if( request()->has('category_id') )
                        @php $category = \App\Models\Category::select(['id', 'title'])->where('id', request()->category_id)->first() @endphp
                        <h2>{{ $category->title }} üzrə məhsullar</h2>
                    @endif
                    @if( request()->has('brand_id') )
                        @php $brand = \App\Models\Brand::select(['id', 'title'])->where('id', request()->brand_id)->first() @endphp
                        <h2>{{ $brand->title }} üzrə məhsullar</h2>
                    @endif
                @endif
            </div>
        </div>
        <div class="row mt-3">
            @foreach( $items as $product )
            <div class="col-lg-3 col-sm-6">
                <div class="product p-4">
                    @if( $product->stock > 0 )
                    <img src="{{ $product->image ?? '' }}" alt="" class="mb-3" route="{{ route('web.product.read', ['product_id' => $product->id]) }}">
                    @else
                    <img src="{{ $product->image ?? '' }}" alt="" class="mb-3 deactive-image" route="{{ route('web.product.read', ['product_id' => $product->id]) }}">
                    @endif
                    <span class="product-badge">Yeni</span>
                    @if( !is_null($product->discounted_price) )
                    <span class="product-discount-badge">Endirim</span>
                    @endif
                    <div class="product-actions">
                        <button class="add-favorite" route="{{ route('web.account.favorite.add', ['product_id' => $product->id]) }}"><i class="fa fa-heart-o"></i></button>
                        <button class="product-button-short" route="{{ route('web.cart.add', ['product_id' => $product->id]) }}"><i class="fa fa-shopping-bag"></i></button>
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
                        <a href="{{ route('web.product.read', ['product_id' => $product->id]) }}">
                            {{ $product->title }}
                        </a>
                        <div class="product-stock">
                            @if( $product->stock > 0 )
                            <a class="stock-state-success"><i class="fa fa-circle"></i> Mövcuddur</a>
                            @else
                            <a class="stock-state-fail"><i class="fa fa-circle"></i> Mövcud deyil</a>
                            @endif
                            <a class="product-art">Art: {{ $product->part_code }}</a>
                        </div>
                        <div class="row align-items-center justify-content-between product-foot-detail">
                            @if( auth()->check() )
                                @if( auth()->user()->is_special == 0 )
                                    @if( !is_null($product->discounted_price) )
                                    <span class="product-price">{{ $product->discounted_price }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px"></span>
                                    @else
                                    <span class="product-price">{{ $product->sale_price }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px"></span>
                                    @endif
                                @else
                                    <span class="product-price">{{ $product->special_price }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px"></span>
                                @endif
                            @else
                                @if( !is_null($product->discounted_price) )
                                <span class="product-price">{{ $product->discounted_price }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px"></span>
                                @else
                                <span class="product-price">{{ $product->sale_price }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px"></span>
                                @endif
                            @endif
                            @if ( $product->stock > 0 )
                            <button 
                                class="product-button" 
                                route="{{ route('web.cart.add', ['product_id' => $product->id]) }}"
                            >
                                <i class="fa fa-shopping-bag"></i>
                            </button>
                            @endif
                        </div>
                        @if( auth()->check() )
                            @if( auth()->user()->is_special == 0 )
                                @if( !is_null($product->discounted_price) )
                                <div class="row">
                                    <span class="discount_price">
                                        -{{ round(100 - (($product->discounted_price * 100) /  $product->sale_price), 2) }}%
                                    </span> <del class="sale_price">{{ $product->sale_price }}</del>
                                </div>
                                @endif
                            @endif
                        @else
                            @if( !is_null($product->discounted_price) )
                            <div class="row">
                                <span class="discount_price">
                                    -{{ round(100 - (($product->discounted_price * 100) /  $product->sale_price), 2) }}%
                                </span> <del class="sale_price">{{ $product->sale_price }}</del>
                            </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4 row justify-content-center">
            <ul class="pagination">
                @for( $i = 1; $i <= $items->lastPage(); $i++ )
                @php
                $query = [];

                if ( request()->has('category_id') ) {
                    $query['category_id'] = request()->category_id;
                }

                if ( request()->has('brand_id') ) {
                    $query['brand_id'] = request()->brand_id;
                }

                if ( request()->has('on_sale') ) {
                    $query['on_sale'] = 1;
                }

                $q = http_build_query($query);
                @endphp
                <li>
                    <a
                        href="{{ route('web.product.index') }}?page={{ $i }}&{{ $q }}" 
                        @if( $i == $items->currentPage() ) class="pagination-active" @endif
                    >{{ $i }}</a>
                </li>
                @endfor
            </ul>
        </div>
    </section>
</div>
@endsection