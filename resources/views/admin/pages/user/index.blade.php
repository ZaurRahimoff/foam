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
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Ad</th>
                                    <th scope="col">Soyad</th>
                                    <th scope="col">İstifadəçi tipi</th>
                                    <th scope="col">E-poçt</th>
                                    <th scope="col">Telefon</th>
                                    <th scope="col">Xüsusi müştəri</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach( $items as $item )
                                <tr>
                                    <th scope="row">{{ $item->id }}</th>
                                    <td>{{ $item->first_name }} </td>
                                    <td>{{ $item->last_name }}</td>
                                    <td>{{ $item->role }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->phone }}</td>
                                    <td>
                                        @if( $item->is_special )
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i></span>
                                        @else
                                        <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i></span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.user.edit', ['user_id' => $item->id]) }}">Bax</a>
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