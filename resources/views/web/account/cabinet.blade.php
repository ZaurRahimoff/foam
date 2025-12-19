@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="p-3">
        <div class="row">
            <span class="page-breadcrump">Əsas — Hesabım — Kabinet</span>
        </div>
        <div class="row">
            <h1 class="page-title">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }} <span class="m-bonus"><i class="fa fa-diamond"></i> Bonus {{ auth()->user()->load('bonus')?->bonus?->bonus ?? 0 }} AZN</span></h1>
        </div>

        <div class="row">
            <span class="user-role">{{ auth()->user()->role }}</span>
        </div>
    </section>
    <section class="px-3">
        <ul class="m-cabinet-navbar">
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
    </section>
</div>
@endsection