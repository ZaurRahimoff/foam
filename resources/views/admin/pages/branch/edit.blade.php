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
                        <form class="row g-3" method="POST" onsubmit="return false" route="{{ route('admin.branch.update', ['branch_id' => $item->id]) }}">
                            <div class="col-6">
                                <label class="form-label">Başlıq</label>
                                <input type="text" class="form-control" name="title" value="{{ $item->title }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Adres</label>
                                <input type="text" class="form-control" name="address" value="{{ $item->address }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Metro</label>
                                <input type="text" class="form-control" name="metro" value="{{ $item->metro }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Is saatlari</label>
                                <input type="text" class="form-control" name="work_hours" value="{{ $item->work_hours }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Telefon</label>
                                <input type="text" class="form-control" name="phone" value="{{ $item->phone }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Email</label>
                                <input type="text" class="form-control" name="email" value="{{ $item->email }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label">Yandex map</label>
                                <input type="text" class="form-control" name="yandex_map_url" value="{{ $item->yandex_map_url }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label">Google map</label>
                                <input type="text" class="form-control" name="google_map_url" value="{{ $item->google_map_url }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label">2gis map</label>
                                <input type="text" class="form-control" name="2_gis_url" value="{{ $item->{'2_gis_url'} }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Telegram</label>
                                <input type="text" class="form-control" name="telegram" value="{{ $item->telegram }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Whatsapp</label>
                                <input type="text" class="form-control" name="whatsapp" value="{{ $item->whatsapp }}">
                            </div>
                            <div class="col-3">
                                <label class="form-label">Şəkil 1</label>
                                <input type="hidden" id="file-src-1" value="{{ $item->images[0] ?? '' }}">
                                <input type="file" id="file-1" class="form-control" route="{{ route('admin.upload') }}">
                            </div>
                            <div class="col-3">
                                <label class="form-label">Şəkil 2</label>
                                <input type="hidden" id="file-src-2" value="{{ $item->images[1] ?? '' }}">
                                <input type="file" id="file-2" class="form-control" route="{{ route('admin.upload') }}">
                            </div>
                            <div class="col-3">
                                <label class="form-label">Şəkil 3</label>
                                <input type="hidden" id="file-src-3" value="{{ $item->images[2] ?? '' }}">
                                <input type="file" id="file-3" class="form-control" route="{{ route('admin.upload') }}">
                            </div>
                            <div class="col-3">
                                <label class="form-label">Şəkil 4</label>
                                <input type="hidden" id="file-src-4" value="{{ $item->images[3] ?? '' }}">
                                <input type="file" id="file-4" class="form-control" route="{{ route('admin.upload') }}">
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

        var images = [];

        for ( var i = 1; i <= 4; i++ ) {
            $(`#file-${i}`).change(function() {
                let file = $(this)[0].files[0];
                let formData = new FormData();
                let route = $(this).attr('route');
                let fileSrc = $(`#file-src-${i}`);

                formData.append('file', file);

                $.ajax({
                    url: route,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        images.push(response.url);
                    }
                });
            });
        }

        $('form').on('submit', function() {
            let formData = new FormData(this);
            let route = $(this).attr('route');

            formData.append('images', JSON.stringify(images));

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