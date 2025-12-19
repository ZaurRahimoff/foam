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
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Detallar</h5>
                        <form 
                            class="row g-3" 
                            method="POST" 
                            onsubmit="return false" 
                            route="{{ route('admin.custom_field.value.store', ['custom_field_id' => request()->route('custom_field_id')]) }}"
                        >
                            <div class="col-12">
                                <label class="form-label">Dəyər adı</label>
                                <input type="text" class="form-control" name="title">
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Paylaş</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Seçimlər</h5>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Dəyər</th>
                                    <th scope="col">Sil</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach( $items as $item )
                                <tr>
                                    <th scope="row">{{ $item->id }}</th>
                                    <td>{{ $item->title }}</td>
                                    <td>
                                        <a 
                                            href="{{ route('admin.custom_field.value.delete', ['custom_field_id' => $item->custom_field_id, 'custom_field_value_id' => $item->id]) }}" 
                                            class="btn btn-danger btn-sm"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </a>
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