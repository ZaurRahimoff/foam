@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="p-3">
        <div class="row">
            <span class="page-breadcrump">Əsas — Çatdırılma</span>
        </div>
        <div class="row">
            <h1 class="page-title" style="font-size: 28px; width: 60%;">{{ $item->title }}</h1>
        </div>
        <div class="row">
            <p style="width: 60%; font-weight: 200;">
            {{ $item->description }}
            </p>
        </div>
        <div class="row">
            <div>
                {!! $item->content !!}
            </div>
        </div>
    </section>
</div>
@endsection