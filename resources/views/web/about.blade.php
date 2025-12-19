@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="p-3">
        <div class="row">
            <span class="page-breadcrump">Əsas — Haqqımızda</span>
        </div>
        <div class="row">
            <h1 class="page-title">Foam Market Haqqında</h1>
        </div>
        <div class="row">
            <div>
            <p style="font-weight: 200;">
            {!! $about->content !!}
            </p>
            </div>
        </div>
    </section>
</div>
@endsection