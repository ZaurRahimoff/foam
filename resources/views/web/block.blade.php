<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link href="{{ asset('/dist/css/app.css') }}?v=68" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
        <link rel="icon" href="{{ asset('/dist/img/ico.ico') }}" type="image/x-icon">
        <title>{{ $title }}</title>
    </head>
    <body>
        @include('web.layouts.header')
        @yield('section')
        @include('web.layouts.footer')
        <button id="to-top"><i class="fa fa-chevron-up"></i></button>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            
            $('#mobile-search-btn').click(function() {
                $('.mobile-search-box').show();
            });

            $('#close-mobile-search-box').click(function() {
                $('.mobile-search-box').hide();
            });
            $('.favorite-action').click(function() {
                window.location.href = $(this).attr('route');
            });

            $('.brand-action').click(function() {
                window.location.href = $(this).attr('route');
            });

            $('.countdown').each(function () {
                const $this = $(this);
                const expireAtStr = $this.data('expire');
                const targetDate = new Date(expireAtStr.replace(' ', 'T'));

                const timer = setInterval(function () {
                    const now = new Date();
                    const diff = targetDate - now;

                    if (diff <= 0) {
                        $this.text('Vaxt bitdi!');
                        clearInterval(timer);
                        return;
                    }

                    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                    $this.text(`${days} gün / ${hours}:${minutes}:${seconds}`);
                }, 1000);
            });

            $(window).scroll(function() {
                if ( $(this).scrollTop() >= 200 ) {
                    $('#to-top').show();
                } else {
                    $('#to-top').hide();
                }
            });

            $('#to-top').click(function() {
                $('html, body').animate({ scrollTop: 0 }, 500);
            });

            $('.banner').click(function() {
                window.location.href = $(this).attr('href');
            });

            $('.blog-card').click(function() {
                window.location.href = $(this).attr('href');
            });

            $('.special-card').click(function() {
                window.location.href = $(this).attr('href');
            });

            $('#user_cabinet_btn').click(function() {
                $('.user_cabinet_dropdown').toggle();
            });

            $('.product img').click(function() {
                window.location.href = $(this).attr('route');
            });

            new Swiper('.header-slider', {
                pagination: {
                    el: '.swiper-pagination',
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                }
            });

            new Swiper('.weekly-slider', {
                loop: true,
                slidesPerView: 1,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                }
            });

            new Swiper('.special-slider', {
                loop: true,
                slidesPerView: 1,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    0: {
                        slidesPerView: 2,
                        spaceBetween: 10
                    },
                    768: {
                        slidesPerView: 6
                    }
                }
            });

            new Swiper('.brand-slider', {
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    clickable: true
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                slidesPerView: 6,
                breakpoints: {
                    0: {
                        slidesPerView: 3,
                        spaceBetween: 30
                    },
                    768: {
                        slidesPerView: 6
                    }
                }
            });

            new Swiper('.aktual-slider', {
                loop: true,
                // autoplay: {
                //     delay: 5000,
                //     disableOnInteraction: false,
                // },
                pagination: {
                    clickable: true
                },
                slidesPerView: 7,
                
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    0: {
                        slidesPerView: 3,
                        spaceBetween: 140
                    },
                    768: {
                        slidesPerView: 7,
                    }
                }
            });

            $('.product').hover(
                function() {
                    $(this).find('.product-actions').css('visibility', 'visible');
                },
                function() {
                    $(this).find('.product-actions').css('visibility', 'hidden');
                }
            );

            $('.header-dropdown').click(function() {
                $('#category-dropdown').toggle();
            });

            $('.cart-dropdown').mouseover(function() {
                $('.cart-modal').show();
            });
            $('.cart-modal').mouseleave(function() {
                $(this).hide();
            });

            $('.cart-dropdown-mobile').click(function() {
                $('.cart-modal').toggle();
            });

            $('.mobile-dropdown-button').click(function() {
                $('.mobile-dropdown').toggle();
            });
        </script>
        @if( auth()->check() )
        <script src="{{ asset('dist/js/cart.js') }}?v=5"></script>
        <script src="{{ asset('dist/js/favorite.js') }}?v=3"></script>
        @else
        <script>
            $('.product-button').click(function() {
                window.location.href = '/account/login'
            });
            $('.product-button-short').click(function() {
                window.location.href = '/account/login'
            });
        </script>
        @endif
    </body>
</html>