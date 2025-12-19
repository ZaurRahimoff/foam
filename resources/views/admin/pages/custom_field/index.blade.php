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
                        <a href="{{ route('admin.custom_field.create') }}" class="btn btn-primary btn-sm mb-3">
                            <i class="bi bi-folder-plus"></i>
                        </a>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Parametr adı</th>
                                    <th scope="col">Aid olduğu kateqoriya(lar)</th>
                                    <th scope="col">Dəyərlər</th>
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
                                        @foreach( $item->categories as $category )
                                        <span class="badge bg-primary">{{ $category->title }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.custom_field.value.index', ['custom_field_id' => $item->id]) }}" class="btn btn-success btn-sm">
                                            <i class="bi bi-card-checklist"></i>
                                        </a>
                                    </td>
                                    <td>{{ $item->created_at }}</td>
                                    <td>
                                        <a href="{{ route('admin.custom_field.edit', ['custom_field_id' => $item->id]) }}">Redaktə et</a>
                                        &nbsp;/&nbsp;
                                        <a href="{{ route('admin.custom_field.delete', ['custom_field_id' => $item->id]) }}">Sil</a>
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