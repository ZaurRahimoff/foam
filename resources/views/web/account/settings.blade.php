@extends('web.block')
@section('section')
<div class="container mt-3 px-4">
    <section class="p-3">
        <div class="row">
            <span class="page-breadcrump">Əsas — Hesabım — Tənzimləmələr</span>
        </div>
        <div class="row">
            <h1 class="page-title">Tənzimləmələr</h1>
        </div>
    </section>
    <section class="p-3">
        <div class="row">
            <div class="col-lg-4 col-sm-12">
                <h2>Şəxsi məlumatlar</h2>
                <form onsubmit="return false" route="{{ route('web.account.update_info') }}">
                    <div class="input-area">
                        <label for="">Ad</label>
                        <input type="text" class="input" name="first_name" value="{{ auth()->user()->first_name }}">
                    </div>
                    <div class="input-area">
                        <label for="">Soyad</label>
                        <input type="text" class="input" name="last_name" value="{{ auth()->user()->last_name }}">
                    </div>
                    <div class="input-area">
                        <label for="">E-poçt</label>
                        <input type="text" class="input" name="email" value="{{ auth()->user()->email }}">
                    </div>
                    <div class="input-area">
                        <label for="">Mobil</label>
                        <input type="text" class="input" name="phone" value="{{ auth()->user()->phone }}">
                    </div>
                    <div class="input-area">
                        <button class="button">Yadda saxla</button>
                    </div>
                </form>
            </div>
            <div class="col-lg-4 col-sm-12">
                <h2>Şifrənin yenilənməsi</h2>
                <form onsubmit="return false" route="{{ route('web.account.update_password') }}">
                    <div class="input-area">
                        <label for="">Şifrə</label>
                        <input type="password" class="input" name="password">
                    </div>
                    <div class="input-area">
                        <label for="">Təkrar şifrə</label>
                        <input type="password" class="input" name="email">
                    </div>
                    <div class="input-area">
                        <button class="button">Yadda saxla</button>
                    </div>
                </form>
            </div>
            <div class="col-lg-4 col-sm-12">
                <h2>Çatdırılma məlumatları</h2>
                <form onsubmit="return false" route="{{ route('web.account.update_delivery') }}">
                    <div class="input-area">
                        <label for="">Ünvan</label>
                        <input type="text" class="input" name="address" value="{{ $delivery?->address }}">
                    </div>
                    <div class="input-area">
                        <label for="">Şəhər</label>
                        <input type="text" class="input" name="city" value="{{ $delivery?->city }}">
                    </div>
                    <div class="input-area">
                        <label for="">Rayon</label>
                        <input type="text" class="input" name="region" value="{{ $delivery?->region }}">
                    </div>
                    <div class="input-area">
                        <button class="button">Yadda saxla</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('form').on('submit', function() {
            let route = $(this).attr('route');
            let formData = new FormData(this);

            $.ajax({
                method: 'POST',
                url: route,
                data: formData,
                contentType: false,
                processData: false,
                success:function(response){
                    Swal.fire({
                        icon: "success",
                        title: "Uğurlu",
                        text: "Məlumat uğurla yeniləndi",
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: "error",
                        title: "Xəta baş verdi",
                        text: "Yenidən cəhd edin",
                    });
                }
            });
        });
    });
</script>
@endsection