<div class="m-footer-navbar">
    <ul>
        <li>
            <a href="{{ route('web.index') }}">
                <span>
                    <i class="fa fa-home"></i>
                    <br>
                    Ana səhifə
                </span>
            </a>
        </li>
        <li>
            <a href="{{ route('web.catalogue') }}">
                <span>
                    <i class="fa fa-navicon"></i>
                    <br>
                    Kataloq
                </span>
            </a>
        </li>
        <li>
            <a href="{{ route('web.cart.index') }}">
                <span>
                    <i class="fa fa-shopping-cart"></i>
                    <br>
                    Səbət <span class="cart-counter">0</span>
                </span>
            </a>
        </li>
        <li>
            <a href="{{ route('web.account.favorite.index') }}">
                <span>
                    <i class="fa fa-heart-o"></i>
                    <br>
                    Bəyəndiklərim
                </span>
            </a>
        </li>
        <li>
            <a href="{{ route('web.account.cabinet') }}">
                <span>
                    <i class="fa fa-user-circle-o"></i>
                    <br>
                    Kabinet
                </span>
            </a>
        </li>
    </ul>
</div>
<footer class="container-fluid footer mt-3 py-4 px-4">
    <div class="row">
        <div class="col-lg-3 col-sm-6">
            <h3>Şirkət</h3>
            <ul class="footer-nav footer-m-nav">
                <li>
                    <a href="{{ route('web.about') }}">Haqqımızda</a>
                </li>
                <li>
                    <a href="{{ route('web.contact') }}">Əlaqə</a>
                </li>
            </ul>
        </div>
        <div class="col-lg-3 col-sm-6">
            <h3>Müştərilər üçün</h3>
            <ul class="footer-nav footer-m-nav">
                <li>
                    <a href="{{ route('web.delivery') }}">Çatdırılma</a>
                </li>
                <li>
                    <a href="{{ route('web.contract') }}">İstifadəçi razılaşması</a>
                </li>
            </ul>
        </div>
        <div class="col-lg-3 col-sm-6">
            <h3>Faydalı</h3>
            <ul class="footer-nav footer-m-nav">
                <li>
                    <a href="{{ route('web.blog.all') }}">Bloq</a>
                </li>
                <li>
                    <a href="#">Vakansiyalar</a>
                </li>
            </ul>
        </div>
        <div class="col-lg-3 col-sm-12">
            <a class="footer-youtube" href="https://youtube.com/@avtopodcast">
                <span style="padding-right: 8px;">Youtube kanalımız</span>
                <span><i class="fa fa-youtube-play"></i></span>
            </a>
            <ul class="footer-nav footer-m-list">
                <li>
                    <a>
                        <i class="fa fa-phone" style="margin-right: 8px;"></i>
                        {{ $contact->phone }}
                    </a>
                </li>
                <li>
                    <a>
                        <i class="fa fa-envelope-o" style="margin-right: 8px;"></i>
                        {{ $contact->email }}
                    </a>
                </li>
            </ul>
            <ul class="footer-social-links">
                <li>
                    <a href="{{ $contact->whatsapp }}"><i class="fa fa-whatsapp"></i></a>
                </li>
                <li>
                    <a href="{{ $contact->instagram }}"><i class="fa fa-instagram"></i></a>
                </li>
                <li>
                    <a href="{{ $contact->facebook }}">
                        <img src="{{ asset('dist/img/tiktok.svg') }}" alt="" style="height: 20px;">
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="footer-hr"></div>
    <div class="row justify-content-between pt-4 pb-4">
        <div class="col-4 footer-links">
            <span>© 2025 Foam Market, VÖEN 1806060431</span>
            <br>
            <a href="{{ route('web.policy') }}"><i class="fa fa-book"></i> Məxfilik siyasəti</a>
        </div>
        <div class="col-2">
            <div class="footer-payments">
            <img src="{{ asset('dist/img/payment_visa.png') }}" alt="" class="footer-payment">
            <img src="{{ asset('dist/img/payment_master.png') }}" alt="" class="footer-payment">
            <img src="{{ asset('dist/img/payment_nagd.png') }}" alt="" class="footer-payment">
            </div>
        </div>
    </div>
</footer>