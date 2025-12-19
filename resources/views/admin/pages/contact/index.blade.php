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
                        <form class="row g-3" method="POST" onsubmit="return false" route="{{ route('admin.contact.update') }}">
                            <div class="col-12">
                                <label class="form-label">Email</label>
                                <input type="text" class="form-control" name="email" value="{{ $item->email }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Telefon</label>
                                <input type="text" class="form-control" name="phone" value="{{ $item->phone }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Facebook</label>
                                <input type="text" class="form-control" name="facebook" value="{{ $item->facebook }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Instagram</label>
                                <input type="text" class="form-control" name="instagram" value="{{ $item->instagram }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Telegram</label>
                                <input type="text" class="form-control" name="telegram" value="{{ $item->telegram }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Whatsapp</label>
                                <input type="text" class="form-control" name="whatsapp" value="{{ $item->whatsapp }}">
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