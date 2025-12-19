@extends('web.block')
@section('section')
<div class="container" style="margin-top: 30px; padding: 0 36px;">
    <section>
        <div class="swiper header-slider">
            <div class="swiper-wrapper">
                @foreach( $slides as $slide )
                <div class="swiper-slide banner" href="{{ $slide->url }}">
                    <img src="{{ $slide->image }}" alt="">
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </section>
    @if( count($weekly->toArray()) > 0)
    <section class="mt-3">
        <div class="swiper weekly-slider">
            <div class="swiper-wrapper">
                @foreach( $weekly as $week )
                <div class="swiper-slide" href="#">
                    <div style="width: 100%;" class="weekly-container">
                        <div class="row align-items-center">
                            <div class="col-lg-4 col-sm-4">
                                <div class="weekly_counter">
                                    <h4>Həftənin məhsulları</h4>
                                    <span data-expire="2025-09-20 22:22:00" class="countdown">Yüklənir...</span>
                                </div>
                            </div>
                            <div class="col-lg-8 col-sm-8">
                                <div class="weekly_campaign">
                                    <div class="row align-items-center">
                                        <div class="col-lg-2 col-sm-4 p-3">
                                            <img src="{{ $week->image }}" alt="">
                                        </div>
                                        <div class="col-lg-8 col-sm-4 p-3">
                                            <span>{{ $week->title }}</span>
                                        </div>
                                        <div class="col-lg-2 col-sm-4 p-3">
                                            <a href="{{ route('web.weekly_campaign', ['weekly_campaign_id' => $week->id]) }}">Bax</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    <section class="mt-3">
        <h2 class="mb-3">
            Aktuallar
        </h2>
        <div class="swiper aktual-slider">
            <div class="swiper-wrapper">
                @foreach( $actuals as $actual )
                <div class="swiper-slide">
                    <a href="{{ $actual->url }}">
                        <img src="{{ $actual->image }}" alt="{{ $actual->title }}">
                    </a>
                </div>
                @endforeach
            </div>
            <div class="swiper-button-prev swp-btn"></div>
            <div class="swiper-button-next swp-btn"></div>
        </div>
    </section>
    <section class="mt-3">
        <div class="row">
            <div class="col-6">
                <h2>Endirimlər</h2>
            </div>
        </div>
        <div class="row mt-3">
            @foreach( $endirims as $product )
            <div class="col-lg-3 col-sm-6">
                <div class="product p-4">
                    @if( $product->stock > 0 )
                    <img src="{{ $product->image }}" alt="" class="mb-3" route="{{ route('web.product.read', ['product_id' => $product->id]) }}">
                    @else
                    <img src="{{ $product->image }}" alt="" class="mb-3 deactive-image" route="{{ route('web.product.read', ['product_id' => $product->id]) }}">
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
        <div class="mt-4 mb-4 text-center">
            <a href="{{ route('web.product.index') }}?on_sale=1" class="product-all">Hamisina bax</a>
        </div>
    </section>
    <section class="mt-3">
        <div class="row">
            <div class="col-6">
                <h2>Ən yaxşı təkliflər</h2>
            </div>
        </div>
        <div class="row mt-3">
            @foreach( $products as $product )
            <div class="col-lg-3 col-sm-6">
                <div class="product p-4">
                    @if( $product->stock > 0 )
                    <img src="{{ $product->image }}" alt="" class="mb-3" route="{{ route('web.product.read', ['product_id' => $product->id]) }}">
                    @else
                    <img src="{{ $product->image }}" alt="" class="mb-3 deactive-image" route="{{ route('web.product.read', ['product_id' => $product->id]) }}">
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
        <div class="mt-4 mb-4 text-center">
            <a href="{{ route('web.product.index') }}" class="product-all">Hamisina bax</a>
        </div>
    </section>
    <section class="mt-3">
        <h2 class="mb-3">
            Populyar katqeoriyalar
        </h2>
        <div class="popular-categories">
            @foreach( $popular_categories as $cat )
            <div>
                <a href="{{ route('web.product.index') }}?category_id={{ $cat->id }}">
                    <img src="{{ $cat->icon }}">
                    <br>
                    <span>{{ $cat->title }}</span>
                </a>
            </div>
            @endforeach
        </div>
    </section>
    <section class="mt-3 mobile-special-slider">
        <div class="row">
            <div class="col-6 mt-3">
                <h2>Faydalı resurslar</h2>
            </div>
        </div>
        <div class="swiper special-slider">
            <div class="swiper-wrapper">
                @foreach( $banners as $banner )
                <div class="swiper-slide" href="#">
                    <div class="special-card" href="{{ $banner->url }}">
                        <img src="{{ $banner->image }}" alt="">
                        <div>
                            <span>{{ $banner->top_title }}</span>
                            <a href="{{ $banner->url }}">{{ $banner->main_title }}</a>
                            <span>{{ $banner->bottom_title }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="mt-3 desktop-special-slider">
        <div class="row">
            <div class="col-6 mt-4">
                <h2>Faydalı resurslar</h2>
            </div>
        </div>
        <div class="special-section">
            <div class="row">
                @foreach( $banners as $banner )
                <div class="col-lg-6 col-sm-12 p-4">
                    <div class="special-card" href="{{ $banner->url }}">
                        <div>
                            <span>{{ $banner->top_title }}</span>
                            <a href="{{ $banner->url }}">{{ $banner->main_title }}</a>
                            <span>{{ $banner->bottom_title }}</span>
                        </div>
                        <img src="{{ $banner->image }}" alt="">
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="mt-3">
        <h2 class="mb-3">
            Bloq
        </h2>
        <div class="blog">
            <div class="row">
                @foreach( $blogs as $blog )
                <div class="col-lg-3 col-sm-6 px-2">
                    <div class="blog-card" href="{{ route('web.blog', ['blog_id' => $blog->id]) }}">
                        <img src="{{ $blog->image }}" alt="">
                        <div class="blog-card-body">
                            <span>{{ $blog->created_at }}</span>
                            <a href="{{ route('web.blog', ['blog_id' => $blog->id]) }}">{{ $blog->title }}</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="mt-3">
        <h2 class="mb-3">Brendlər</h2>
        <div class="swiper brand-slider">
            <div class="swiper-wrapper">
                @foreach( $brands as $brand )
                <div class="swiper-slide">
                    <img src="{{ $brand->icon }}" alt="{{ $brand->title }}" route="{{ route('web.product.index') }}?brand_id={{ $brand->id }}" class="brand-action">
                </div>
                @endforeach
            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </section>
</div>
@endsection