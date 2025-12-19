@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="p-3">
        <div class="row">
            <span class="page-breadcrump">Əsas — Sifariş</span>
        </div>
        <div class="row">
            <h1 class="page-title">Sifarişin rəsmiləşməsi</h1>
        </div>
    </section>
    <!-- <div class="row">
        <iframe
            id="epoint"
            src="https://ecomm.pashabank.az:443/ecomm2/ClientHandler?trans_id=I5dT8jSdUojFoBArSgQWn4XtuL8%3D"
            width="100%"
            height="600"
            frameborder="1"
        ></iframe>
    </div> -->
    <div class="row">
        <div class="col-lg-8 col-sm-12">
            <section class="p-3">
                <h2>Çatdırılma məlumatları</h2>
                <input type="hidden" id="delivery_type_id" value="1">
                <div class="empty-line"></div>
                <span class="label-span">Ünvan</span>
                <input type="text" class="input" id="address" value="{{ $user?->deliveryDetail?->address }}">
                <div class="empty-line"></div>
                <span class="label-span">Əlaqə nömrəsi</span>
                <input type="text" class="input" id="phone" value="{{ $user->phone }}">
                <div class="empty-line"></div>
                <span class="label-span">Şəhər</span>
                <select class="select" id="city">
                    @foreach( \App\Utils\GeneralUtil::cities() as $city )
                    <option value="{{ $city }}" @if( $city == $user?->deliveryDetail?->city ) selected @endif >{{ $city }}</option>
                    @endforeach
                </select>
                <div id="region-selector">
                    <div class="empty-line"></div>
                    <span class="label-span">Rayon</span>
                    <select class="select" id="region">
                        <option value="">Seç</option>
                        @foreach( \App\Utils\GeneralUtil::regions() as $region )
                        <option value="{{ $region }}" @if( $region == $user?->deliveryDetail?->region ) selected @endif>{{ $region }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="empty-line"></div>
                <span class="label-span">Ödəmə növü</span>
                <p id="lg"></p>
                <input type="hidden" id="payment-type" value="cash">
                <div class="payment_types row">
                    <div class="col-lg-3 col-sm-12 p-1">
                        <div class="payment_type payment_type_unselected" action-type="card">
                            <span><i class="fa fa-credit-card"></i> Bank kartı ilə</span>
                        </div>
                    </div>
                    <!-- <div class="col-lg-3 col-sm-12 p-1">
                        <div class="payment_type payment_type_unselected" action-type="wallet">
                            <span><i class="fa fa-google-wallet"></i> Apple/Google Pay</span>
                        </div>
                    </div> -->
                    <div class="col-lg-3 col-sm-12 p-1">
                        <div class="payment_type payment_type_unselected" action-type="bonus">
                            <span><i class="fa fa-diamond"></i> Bonus ilə</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-12 p-1">
                        <div class="payment_type payment_type_unselected via_card" action-type="cash">
                            <span><i class="fa fa-handshake-o"></i> Nağd/Qapıda ödəmə</span>
                        </div>
                    </div>
                </div>
                <div class="empty-line"></div>
                <span class="label-span">Çatdırılma üsulu</span>
                <div class="row delivery_types">
                    <div class="col-lg-4 col-sm-12 p-1">
                        <div class="delivery_type delivery_type_selected" type-id="1" type-price="6.00">
                            <div>
                                <b>Kuryer xidməti</b>
                                <p>1-2 gün ərzində</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-12 p-1">
                        <div class="delivery_type delivery_type_unselected" type-id="2" type-price="10.00">
                            <div>
                                <b>Ekspress kuryer xidməti</b>
                                <p>1-2 saat ərzində</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <section class="p-3">
                <h2>Kuryer üçün əlavə qeyd</h2>
                <textarea id="note" class="input"></textarea>
                <div class="empty-line"></div>
                <button class="button" id="submit-order" route="{{ route('web.order.submit') }}">Tamamla</button>
            </section>
        </div>
        <div class="col-lg-4 col-sm-12">
            <div class="order-intro">
                <h3>Sifarişiniz</h3>
                @php
                    $price = 0;
                    $bonus = 0;
                @endphp
                @foreach( $cart as $item )
                @php $bonus += ($item->product->bonus * $item->quantity) @endphp
                @php
                    $price += (
                        $item->quantity * (
                            auth()->user()->is_special
                            ? $item->product->special_price
                            : (
                                !is_null($item->product->discounted_price)
                                ? $item->product->discounted_price
                                : $item->product->sale_price
                            )
                        )
                    ) 
                @endphp
                <div class="order-intro-list">
                    <span class="order-intro-list-param">{{ $item->product->title }}</span>
                    <span class="order-intro-list-value">
                        {{ $item->quantity }} x 
                        {{
                            (
                                auth()->user()->is_special
                                ? $item->product->special_price
                                : (
                                    !is_null($item->product->discounted_price)
                                    ? $item->product->discounted_price
                                    : $item->product->sale_price
                                )
                            )
                        }} AZN
                    </span>
                </div>
                @endforeach
                <div class="order-intro-list">
                    <span class="order-intro-list-param">Bonus</span>
                    <span class="order-intro-list-value">{{ $bonus }} AZN</span>
                </div>
                <div class="order-intro-list">
                    <span class="order-intro-list-param">Karqo</span>
                    <span class="order-intro-list-value"><p id="cargo-price" style="display: inline-block;">0</p> AZN</span>
                </div>
                <div class="hr"></div>
                <div class="order-total">
                    <span>Ümumi</span>
                    <b><span class="total-order-price">{{ $price }}</span> AZN</b>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="loader">
    <div>
        <div class="spinner"></div>
    </div>
</div>
<style>
    #loader {
        width: 100%;
        height: 100vh;
        position: fixed;
        top: 0;
        z-index: 999999;
        background: rgba(255, 255, 255, 0.4);
        display: none;
    }
    #loader > div {
        width: 100%;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .spinner {
      width: 40px;
      height: 40px;
      border: 4px solid #ccc;
      border-top-color: #3498db;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }
</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('dist/js/order.js') }}?v=6"></script>
@endsection