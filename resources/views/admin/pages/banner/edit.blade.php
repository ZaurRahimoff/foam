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
                        <form class="row g-3" method="POST" onsubmit="return false" route="{{ route('admin.banner.update', ['banner_id' => $item->id]) }}">
                            <div class="col-12">
                                <label class="form-label">Başlıq</label>
                                <input type="text" class="form-control" name="top_title" value="{{ $item->top_title }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Başlıq</label>
                                <input type="text" class="form-control" name="main_title" value="{{ $item->main_title }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Başlıq</label>
                                <input type="text" class="form-control" name="bottom_title" value="{{ $item->bottom_title }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Link</label>
                                <input type="text" class="form-control" name="url" value="{{ $item->url }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Şəkil</label>
                                <input type="hidden" name="image" id="file-src" value="{{ $item->image }}">
                                <input type="file" id="file" class="form-control" route="{{ route('admin.upload') }}">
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