@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="mt-3">
        <div class="row p-3">
            <span class="page-breadcrump">Əsas — Məhsullar — {{ $item->category->title }} — {{ $item->title }}</span>
        </div>
        <div class="row mb-4">
            <div class="col-lg-6 col-sm-12 px-3">
                <h2 class="product-title">{{ $title }}</h2>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-lg-8 col-sm-12 px-3">
                <div class="product-media-card">
                    <div class="product-media-card-header row justify-content-between align-items-center">
                        <ul>
                            <li>
                                <div class="badge">Yeni</div>
                            </li>
                            <li>
                                <div class="product-arrikul">Art: {{ $item->part_code }}</div>
                            </li>
                        </ul>
                        <ul class="align-items-center">
                            <li>
                                <img src="{{ $item->brand->icon }}" alt="{{ $item->brand->title }}" class="product-brand-icon">
                            </li>
                            <li>
                                <button class="product-view-action">
                                    <i class="fa fa-heart"></i>
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="product-media-card-image">
                        <img src="{{ $item->image }}" alt="">
                    </div>
                    <div class="product-media-actions">
                        @if( !is_null($item->discounted_price) )
                        <h2>
                            {{ $item->discounted_price }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px">
                            <del style="color: #888; font-weight: 400; font-size: 16px;">{{ $item->sale_price }}</del>
                        </h2>
                        <div class="discount-badge mt-2 mb-2">
                            <p>Endirim</p>
                            <span>-{{ round(100 - (($item->discounted_price * 100) /  $item->sale_price), 2) }}%</span>
                        </div>
                        @else
                        <h2>{{ $item->sale_price }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px"></h2>
                        @endif
                        <div class="product-stock">
                            @if( $item->stock > 0 )
                            <a class="stock-state-success"><i class="fa fa-circle"></i> Mövcuddur</a>
                            @else
                            <a class="stock-state-fail"><i class="fa fa-circle"></i> Mövcud deyil</a>
                            @endif
                        </div>
                        <div class="aside-product-bonus">
                            <span>Bonus:</span> <b>{{ $item->bonus }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px"></b>
                        </div>
                        @if( $item->stock > 0 )
                        <button class="add-to-card product-button-short" route="{{ route('web.cart.add', ['product_id' => request()->route('product_id')]) }}">
                            <i class="fa fa-shopping-bag"></i>
                            Səbətə at
                        </button>
                        @else
                        <button class="add-to-card-deactivated product-button-short">
                            <i class="fa fa-shopping-bag"></i>
                            Məhsul bitib
                        </button>
                        @endif
                    </div>
                </div> 
                <div class="product-desc mt-3">
                    <span class="product-info-button">Təsvir</span>
                    <p>
                        {!! $item->description !!}
                    </p>

                    @if( !is_null($item->video_url) )
                    {!! (new \App\Utils\YoutubeUtil( $item->video_url ))->render() !!}
                    @endif
                </div>
                <div class="row mt-3">
                    <h2>Oxşar məhsullar</h2>
                </div>
                <div class="other-products row mt-3">
                    
                    @foreach( $products as $product )
                    <div class="col-lg-4 col-sm-6">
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
            </div>
            <div class="col-lg-4 col-sm-12 px-4 product_aside">
                @if( !is_null($item->discounted_price) )
                <h2>
                    {{ $item->discounted_price }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px">
                    <del style="color: #888; font-weight: 400; font-size: 16px;">{{ $item->sale_price }}</del>
                </h2>
                @if( auth()->check() )
                    @if( auth()->user()->is_special == 0 )
                    <div class="discount-badge mt-2 mb-2">
                        <p>Endirim</p>
                        <span>-{{ round(100 - (($item->discounted_price * 100) /  $item->sale_price), 2) }}%</span>
                    </div>
                    @endif
                @else
                <div class="discount-badge mt-2 mb-2">
                    <p>Endirim</p>
                    <span>-{{ round(100 - (($item->discounted_price * 100) /  $item->sale_price), 2) }}%</span>
                </div>
                @endif
                @else
                <h2>{{ $item->sale_price }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px"></h2>
                @endif
                <div class="product-stock">
                    @if( $item->stock > 0 )
                    <a class="stock-state-success"><i class="fa fa-circle"></i> Mövcuddur</a>
                    @else
                    <a class="stock-state-fail"><i class="fa fa-circle"></i> Mövcud deyil</a>
                    @endif
                </div>
                <div class="aside-product-bonus">
                    <span>Bonus:</span> <b>{{ $item->bonus }} <img src="{{ asset('dist/img/azn_black.svg') }}" alt="" style="width: 14px"></b>
                </div>
                @if( $item->stock > 0 )
                <button class="add-to-card product-button-short" route="{{ route('web.cart.add', ['product_id' => request()->route('product_id')]) }}">
                    <i class="fa fa-shopping-bag"></i>
                    Səbətə at
                </button>
                @else
                <button class="add-to-card-deactivated product-button-short">
                    <i class="fa fa-shopping-bag"></i>
                    Məhsul bitib
                </button>
                @endif
                @if( count($variations) > 0 )
                <span class="variation-title mt-3 mb-3">Digər ölçülər də mövcuddur</span>
                <div class="product-variations mt-3">
                @foreach( $variations as $variation )
                    @if( $variation['pid'] == request()->route('product_id') ) @continue @endif
                    <a 
                        href="{{ route('web.product.read', ['product_id' => $variation['pid']]) }}"
                        @if( $variation['pid'] == request()->route('product_id'))
                        class="product-variations-active"
                        @endif
                    >{{ $variation['title'] }}</a>
                @endforeach
                </div>
                @endif
                <div class="product-parameters">
                    <a>Xüsusiyyətlər</a>
                    @foreach($item->details as $detail)
                    <b>{{ $detail->field->title }}: </b> <span>{{ $detail->value->title }}</span>
                    <br>
                    @endforeach
                </div>
                <div class="product-aside-links">
                    <center>
                        <img src="{{ $item->brand->icon }}" alt="" style="height: 60px;">
                    </center>
                    <ul class="product-aside-list">
                        <li>
                            <a href="{{ route('web.product.index') }}?category_id={{ $item->category->id }}">Kateqoriyaya görə məhsullar</a>
                        </li>
                        <li>
                            <a href="{{ route('web.product.index') }}?brand_id={{ $item->brand->id }}">Brendə görə məhsullar</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection