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
                        <h5 class="card-title">Cədvəl</h5>
                        <a href="{{ route('admin.category.create') }}" class="btn btn-success btn-sm mb-3">Yeni kateqoriya</a>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Kateqoriya adı</th>
                                    <th scope="col">Icon</th>
                                    <th scope="col">Yaranma tarixi</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach( $items as $item )
                                <tr>
                                    <th scope="row">{{ $item->id }}</th>
                                    <td>{{ $item->title }}</td>
                                    <td>
                                        <img src="{{ $item->icon }}" alt="" style="height: 30px;">
                                    </td>
                                    <td>{{ $item->created_at }}</td>
                                    <td>
                                        <a href="{{ route('admin.category.edit', ['category_id' => $item->id]) }}">Redaktə et</a>
                                        &nbsp;/&nbsp;
                                        <a href="{{ route('admin.category.delete', ['category_id' => $item->id]) }}">Sil</a>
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
</main>
@include('admin.layouts.footer')
@endsection