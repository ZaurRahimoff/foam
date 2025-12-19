@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="">
        <h2 class="mb-3">
            Kataloq
        </h2>
        <div class="popular-categories">
            @foreach( $categories as $cat )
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
</div>
@endsection