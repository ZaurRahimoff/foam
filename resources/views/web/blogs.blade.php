@extends('web.block')
@section('section')
<div class="container" style="margin-top: 30px; padding: 0 36px;">
    <section class="mt-3">
        <h2 class="mb-3">
            Bloq
        </h2>
        <div class="blog">
            <div class="row">
                @foreach( $items as $blog )
                <div class="col-lg-3 px-2">
                    <div class="blog-card" href="{{ route('web.blog', ['blog_id' => $blog->id]) }}">
                        <img src="{{ $blog->image }}" alt="">
                        <div class="blog-card-body">
                            <span>{{ $blog->created_at }}</span>
                            <a href="{{ route('web.blog', ['blog_id' => $blog->id]) }}">{{ $blog->title }}</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="mt-4 row justify-content-center">
            <ul class="pagination">
                @for( $i = 1; $i <= $items->lastPage(); $i++ )
                <li>
                    <a
                        href="{{ route('web.blog.all') }}?page={{ $i }}@if( request()->has('category_id') )&?category_id={{ request()->category_id }}@endif" 
                        @if( $i == $items->currentPage() ) class="pagination-active" @endif
                    >{{ $i }}</a>
                </li>
                @endfor
            </ul>
        </div>
    </section>
</div>
@endsection