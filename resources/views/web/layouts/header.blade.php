<div class="header">
    <div class="container-fluid px-4">
        <div class="row align-items-center">
            <div class="col-2 p-2">
                <a href="{{ route('web.index') }}" class="logo">
                    <b>Foamarket</b>
                    <span class="logo-slogan">Avtoqulluq üçün hər şey bir yerdə!</span>
                </a>
            </div>
            <div class="col-2 p-2">
                <button class="header-dropdown">
                    <b>
                        <i class="fa fa-bars"></i>
                        Kataloq
                    </b>
                    <i class="fa fa-caret-down"></i>
                </button>
            </div>
            <div class="col-4 p-2">
                <form class="searchbar" action="{{ route('web.product.index') }}">
                    <input type="text" placeholder="Axtar" name="search">
                    <button>
                        <i class="fa fa-search"></i>
                    </button>
                </form>
            </div>
            <div class="col-2 p-2">
                <b class="header-phone">{{ $contact->phone }}</b>
            </div>
            <div class="col-2">
                <div class="header-actions">
                    <button class="favorite-action" route="{{ route('web.account.favorite.index') }}">
                        <i class="fa fa-heart"></i>
                        <span route="{{ route('web.account.favorite.get_count') }}" id="favorite_count">0</span>
                    </button>
                    <button class="cart-dropdown">
                        <i class="fa fa-shopping-bag"></i>
                        <span class="cart-counter" route="{{ route('web.cart.cart-count') }}">0</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="cart-modal" route="{{ route('web.cart.user-cart') }}">
    <div class="cart-modal-products"></div>
    <div class="empty-cart">
        <i class="fa fa-shopping-bag"></i>
        <br>
        <span>Sizin səbətiniz boşdur</span>
    </div>
    @if( auth()->check() )
    <div class="cart-modal-footer">
        <div class="cart-modal-release">
            <span class="clear-cart" route="{{ route('web.cart.clear') }}"><i class="fa fa-close"></i> Səbəti təmizlə</span>
            <span class="total-cart">Ümumi: 0 AZN</span>
        </div>
        <div class="cart-modal-link">
            <a href="{{ route('web.cart.index') }}">Səbətə keç</a>
        </div>
    </div>
    @endif
</div>
<div id="category-dropdown" class="p-3">
    <div class="category-items">
    @foreach( $categories as $category )
        <div class="category-item">
            <div class="category-img">
                <img src="{{ $category->icon }}" alt="">
            </div>
            <div class="category-title">
                <a href="{{ route('web.product.index') }}?category_id={{ $category->id }}">{{ $category->title }}</a>
            </div>
        </div>
    @endforeach
    </div>
</div>
<div class="container-fluid header-nav py-1 px-4">
    <div class="row justify-content-between align-items-center">
        <div class="col-2">
            <a class="header-location">
                <i class="fa fa-map-marker"></i>
                Azərbaycan, Bakı
            </a>
        </div>
        <div class="col-6">
            <ul class="header-navbar">
                <li>
                    <a href="{{ route('web.product.index') }}?on_sale=1">Endirimlər</a>
                </li>
                <li>
                    <a href="{{ route('web.blog.all') }}">Bloq</a>
                </li>
                <li>
                    <a href="{{ route('web.delivery') }}">Çatdırılma</a>
                </li>
                <li>
                    <a href="{{ route('web.clients') }}">Müştərilər</a>
                </li>
                <li>
                    <a href="{{ route('web.about') }}">Haqqımızda</a>
                </li>
                <li>
                    <a href="{{ route('web.contact') }}">Əlaqə</a>
                </li>
            </ul>
        </div>
        <div class="col-2">
            @if( auth()->check() )
            <div class="row justify-content-end">
                <span class="bonus">
                <i class="fa fa-diamond"></i>&nbsp;Bonus {{ auth()->user()->load('bonus')?->bonus?->bonus ?? 0 }}
                    <img src="{{ asset('dist/img/azn.svg') }}" alt="">
                </span>
                <button id="user_cabinet_btn">
                    <i class="fa fa-user-circle-o"></i>
                    {{ auth()->user()->first_name }}
                    <i class="fa fa-caret-down"></i>
                </button>
            </div>
            @else
            <div class="row justify-content-end">
                <a href="{{ route('web.account.login') }}" id="login_account">
                    <i class="fa fa-user-circle-o"></i>
                    Giriş
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

@if( auth()->check() )
<div class="user_cabinet_dropdown" style="display: none;">
    <div class="user_cabinet_header">
        <h4><i class="fa fa-user-circle-o"></i> {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</h4>
        <span>{{ auth()->user()->role }}</span>
        @if( auth()->user()->is_special )
        <i class="fa fa-check-circle" style="color: #4c75ba;"></i>
        @endif
    </div>
    <ul>
        <li>
            <a href="{{ route('web.account.orders') }}"><i class="fa fa-shopping-bag"></i> Sifarişlərim</a>
        </li>
        <li>
            <a href="{{ route('web.account.favorite.index') }}"><i class="fa fa-heart-o"></i> Bəyəndiklərim</a>
        </li>
        <li>
            <a href="{{ route('web.account.setting') }}"><i class="fa fa-gear"></i> Tənzimləmələr</a>
        </li>
        <li>
            <a href="{{ route('web.account.logout') }}"><i class="fa fa-sign-out"></i> Çıxış</a>
        </li>
    </ul>
</div>
@endif

<div class="mobile-header">
    <div class="row align-items-center mobile-header-lent">
        <div class="col-sm-2 p-3">
            <button class="mobile-dropdown-button">
                <i class="fa fa-bars"></i>
            </button>
        </div>
        <div class="col-sm-8">
            <div class="row justify-content-center">
            <a href="{{ route('web.index') }}" class="logo">
                <b>Foamarket</b>
                <span class="logo-slogan">Avtoqulluq üçün <br>hər şey bir yerdə!</span>
            </a>
            </div>
        </div>
        <div class="col-sm-2">
            <ul class="mobile-header-actions">
                <li>
                    <a id="mobile-search-btn">
                        <i class="fa fa-search"></i>
                    </a>
                </li>
                <li>
                    <a href="tel:{{ $contact->phone }}">
                        <i class="fa fa-phone"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="mobile-search-box">
    <form action="{{ route('web.product.index') }}">
        <input type="text" placeholder="Axtar" name="search">
        <span id="close-mobile-search-box"><i class="fa fa-close"></i></span>
    </form>
</div>
<div class="mobile-dropdown">
    <ul class="mobile-dropdown-top-list">
        <li>
            <a href="{{ route('web.catalogue') }}">Kataloq</a>
        </li>
        <li>
            <a href="{{ route('web.index') }}">Ana səhifə</a>
        </li>
        <li>
            <a href="{{ route('web.delivery') }}">Çatdırılma</a>
        </li>
        <li>
            <a href="{{ route('web.clients') }}">Müştərilər</a>
        </li>
        <li>
            <a href="{{ route('web.about') }}">Haqqımızda</a>
        </li>
        <li>
            <a href="{{ route('web.contact') }}">Əlaqə</a>
        </li>
    </ul>
    <ul class="mobile-dropdown-bottom-list">
        <li>
            <a>Azərbaycan, Bakı</a>
        </li>
        <li>
            <a>{{ $contact->phone }}</a>
        </li>
    </ul>
</div>