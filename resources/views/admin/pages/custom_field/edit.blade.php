@extends('admin.block')
@section('section')
@include('admin.layouts.header')
@include('admin.layouts.aside')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>{{ $title }}</h1>
        <nav>
            <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item">Pages</li>
            <li class="breadcrumb-item active">Blank</li>
            </ol>
        </nav>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Detallar</h5>
                        <form class="row g-3" method="POST" onsubmit="return false" route="{{ route('admin.custom_field.update', ['custom_field_id' => $item->id]) }}">
                            <div class="col-12">
                                <label class="form-label">Parametr adı</label>
                                <input type="text" class="form-control" name="title" value="{{ $item->title }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Aid olduğu kateqoriya(lar)</label>
                                <select class="form-select" multiple="" name="categories[]">
                                    <option value="">--Seç</option>
                                    @foreach( $categories as $category )
                                    <option value="{{ $category->id }}" @if(in_array($category->id, $item->categories->pluck('id')->toArray())) selected @endif>
                                        @if( $category->parent_id != null )
                                        &nbsp;&nbsp;
                                        @endif
                                        {{ $category->title }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Paylaş</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@include('admin.layouts.footer')
@endsection