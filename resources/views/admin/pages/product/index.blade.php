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
    <div class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Filter</h5>
                        <form action="{{ route('admin.product.index') }}" method="GET">
                            <div class="row">
                                <div class="col-lg-2">
                                    <input type="text" class="form-control" placeholder="Məhsul kodu" name="part_code">
                                </div>
                                <div class="col-lg-3">
                                    <select class="form-select" name="category_id">
                                        <option value="">--Kateqoriya</option>
                                        @foreach( $categories as $category )
                                        <option value="{{ $category->id }}">{{ $category->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3">
                                    <select class="form-select" name="on_sale">
                                        <option value="">--Endirim</option>
                                        <option value="1">Endirimli</option>
                                        <option value="0">Endirimsiz</option>
                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    <button type="submit" class="btn btn-primary">Submit Form</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Cədvəl</h5>
                        <a href="{{ route('admin.product.create') }}" class="btn btn-success btn-sm mb-3">
                            <i class="bi bi-folder-plus"></i>
                        </a>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Şəkil</th>
                                    <th scope="col">Məhsul adı</th>
                                    <th scope="col">İlkin qiymət</th>
                                    <th scope="col">Satış qiyməti</th>
                                    <th scope="col">Xüsusi qiymət</th>
                                    <th scope="col">Yaranma tarixi</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach( $items as $item )
                                <tr>
                                    <th scope="row">{{ $item->id }}</th>
                                    <td><img src="{{ $item->image }}" style="height: 30px;"></td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->initial_price }}</td>
                                    <td>{{ $item->sale_price }}</td>
                                    <td>{{ $item->special_price }}</td>
                                    <td>{{ $item->created_at }}</td>
                                    <td>
                                        <a href="{{ route('admin.product.edit', ['product_id' => $item->id]) }}">Redaktə et</a>
                                        &nbsp;/&nbsp;
                                        <a href="{{ route('admin.product.delete', ['product_id' => $item->id]) }}">Sil</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Səhifə</h5>
                        <nav aria-label="Page navigation example">
                            <ul class="pagination">
                                @for( $i = 1; $i <= $items->lastPage(); $i++ )
                                <li class="page-item"><a class="page-link" href="{{ route('admin.product.index') }}?page={{ $i }}">{{ $i }}</a></li>
                                @endfor
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@include('admin.layouts.footer')
@endsection