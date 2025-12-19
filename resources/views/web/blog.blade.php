@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="p-3">
        <div class="row">
            <span class="page-breadcrump">Əsas — Bloq — {{ $item->title }}</span>
        </div>
        <div class="row">
            <h1 class="page-title">{{ $item->title }}</h1>
        </div>
        <div class="row">
            <div class="col-7">
                {!! $item->content !!}

                <br>
                @if( !is_null($item->video_url) )
                {!! (new \App\Utils\YoutubeUtil( $item->video_url ))->render() !!}
                @endif
            </div>
            <div class="col-5 pr-4">
                <img src="{{ $item->image }}" alt="" style="width: 100%;">
            </div>
        </div>
    </section>
</div>
@endsection