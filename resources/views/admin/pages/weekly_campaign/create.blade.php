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
                        <form class="row g-3" method="POST" onsubmit="return false" route="{{ route('admin.weekly_campaign.store') }}">
                            <div class="col-12">
                                <label class="form-label">Başlıq</label>
                                <input type="text" class="form-control" name="title">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Şəkil</label>
                                <input type="hidden" name="image" id="file-src">
                                <input type="file" id="file" class="form-control" route="{{ route('admin.upload') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Bitmə tarixi</label>
                                <input type="datetime-local" class="form-control" name="expire_date">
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
                        <h5 class="card-title">Mehsullar</h5>
                        <div style="max-height: 300px; overflow: auto;">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th width="30"></th>
                                        <th>Mehsul</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach( $products as $product )
                                    <tr>
                                        <td>
                                            <input type="checkbox" row-id="{{ $product->id }}">
                                        </td>
                                        <td>
                                            <img src="{{ $product->image }}" alt="" style="height: 30px;">
                                            {{ $product->title }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@include('admin.layouts.footer')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {

        $('#file').change(function() {
            let file = $(this)[0].files[0];
            let formData = new FormData();
            let route = $(this).attr('route');
            let fileSrc = $('#file-src');

            formData.append('file', file);

            $.ajax({
                url: route,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    fileSrc.val(response.url);
                }
            });
        });

        $('form').on('submit', function() {
            let formData = new FormData(this);
            let route = $(this).attr('route');

            let selectedProducts = $('[row-id]:checked');
            let productsIds = [];

            for ( p of selectedProducts ) {
                productsIds.push($(p).attr('row-id'));
            }

            formData.append('products', JSON.stringify(productsIds));

            $.ajax({
                url: route,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    window.location.href = response.redirect_url;
                }
            });
        });
    });
</script>
@endsection