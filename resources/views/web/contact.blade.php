@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="p-3">
        <div class="row">
            <span class="page-breadcrump">Əsas — Əlaqə</span>
        </div>
        <div class="row">
            <h1 class="page-title">“Foamarket™ – Bakıda və bütün Azərbaycanda pərakəndə avtomobil qulluq məhsulları mağazası.”</h1>
        </div>
        <div class="row">
            <p class="page-desc">
            Foamarket – avtomobil həvəskarları üçün peşəkar qulluq məhsulları. Sevdiyiniz avtomobilə lazım olan hər şey bir ünvanda.Sizi hər gün saat 10:00-dan 21:00-dək gözləyirik.
            </p>
        </div>
    </section>
    @foreach( $branches as $branch )
    <section class="p-3">
        <div class="branch-card">
            <div class="row align-items-center">
                <div class="col-lg-4 col-sm-12 p-3">
                    <img src="{{ $branch->images[0] }}" alt="" style="width: 100%; height: 280px; vertical-align: middle; object-fit:cover;">
                </div>
                <div class="col-lg-8 col-sm-12 p-3">
                    <div class="row">
                        <div class="col-12">
                            <h2 class="branch-title">{{ $branch->title }}</h2>
                            <p>{{ $branch->address }}</p>
                        </div>
                        <div class="col-12 pt-4">
                            <ul class='branch-list'>
                                <li>
                                    <span><img src="{{ asset('dist/img/metro.svg') }}" alt="" style="height: 12px;"> {{ $branch->metro }}</span>
                                </li>
                                <li>
                                    <span><i class="fa fa-clock-o"></i> {{ $branch->work_hours }}</span>
                                </li>
                                <li>
                                    <span><i class="fa fa-phone"></i> {{ $branch->phone }}</span>
                                </li>
                                <li>
                                    <span><i class="fa fa-envelope-o"></i> {{ $branch->email }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 pt-4">
                            <ul class="branch-btn-list">
                                <li>
                                    <a href="{{ $branch->yandex_map_url }}" target="_blank"><i class="fa fa-map-marker"></i> Yandex Xəritə</a>
                                </li>
                                <li>
                                    <a href="{{ $branch->google_map_url }}" target="_blank"><i class="fa fa-map-marker"></i> Google Xəritə</a>
                                </li>
                                <li>
                                    <a href="{{ $branch->{'2_gis_url'} }}" target="_blank"><i class="fa fa-map-marker"></i> 2GIS Xəritə</a>
                                </li>
                                <li>
                                    <a class="cicrle-btn" href="{{ $branch->telegram }}" target="_blank"><i class="fa fa-telegram"></i></a>
                                </li>
                                <li>
                                    <a class="cicrle-btn" href="{{ $branch->whatsapp }}" target="_blank"><i class="fa fa-whatsapp"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endforeach
</div>
@endsection