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
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Detallar</h5>
                        <form class="row g-3" method="POST" onsubmit="return false" route="{{ route('admin.user.update', ['user_id' => $item->id]) }}">
                            <div class="col-12">
                                <label class="form-label">Email</label>
                                <input type="text" class="form-control" name="email" value="{{ $item->email }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Telefon</label>
                                <input type="text" class="form-control" name="phone" value="{{ $item->phone }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Ad</label>
                                <input type="text" class="form-control" name="first_name" value="{{ $item->first_name }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Soyad</label>
                                <input type="text" class="form-control" name="last_name" value="{{ $item->last_name }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Status</label>
                                <select name="is_special" class="form-control">
                                    <option value="1" @if( $item->is_special == 1 ) selected @endif>Xüsusi müştəri</option>
                                    <option value="0" @if( $item->is_special == 0 ) selected @endif>Adi müştəri</option>
                                </select>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Yadda saxla</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Bonus</h5>
                        <form route="{{ route('admin.user.update_bonus', ['user_id' => $item->id]) }}" method="POST" onsubmit="return false">
                            <div class="col-12">
                                <label class="form-label">Bonus</label>
                                <input type="text" class="form-control" name="bonus" value="{{ $item->bonus->bonus }}">
                            </div>
                            <div class="text-center mt-3">
                                <button type="submit" class="btn btn-primary">Yadda saxla</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Çatdırılma məlumatları</h5>
                        <form route="{{ route('admin.user.update_delivery', ['user_id' => $item->id]) }}" method="POST" onsubmit="return false">
                            <div class="col-12">
                                <label class="form-label">Adres</label>
                                <input type="text" class="form-control" name="address" value="{{ $item?->deliveryDetail?->address }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Adres</label>
                                <input type="text" class="form-control" name="city" value="{{ $item?->deliveryDetail?->city }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Adres</label>
                                <input type="text" class="form-control" name="region" value="{{ $item?->deliveryDetail?->region }}">
                            </div>
                            <div class="text-center mt-3">
                                <button type="submit" class="btn btn-primary">Yadda saxla</button>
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