@extends('web.block')
@section('section')
<div class="container-fluid mt-3 px-4">
    <section class="p-3">
        <div class="row">
            <span class="page-breadcrump">Əsas — Daxil ol</span>
        </div>
        <div class="row">
            <h1 class="page-title">Hesaba giriş</h1>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-5 col-sm-12">
                <form onsubmit="return false" class="form" route="{{ route('web.account.register') }}">
                    @csrf
                    <div class="form-header">
                        <ul>
                            <li>
                                <a>Qeydiyyat</a>
                            </li>
                        </ul>
                    </div>
                    <div class="form-body">
                        <div class="input-area">
                            <label>Ad:</label>
                            <input type="text" class="input" name="first_name">
                        </div>
                        <div class="input-area">
                            <label>Soyad:</label>
                            <input type="text" class="input" name="last_name">
                        </div>
                        <div class="input-area">
                            <label>Mən kiməm <span class="label-tooltip" title="Avtoyuma və detailing seçimi ilə xüsusi qiymət əldə edin. Xüsusi qiymət yalnız hesabınız təsdiqləndikdən sonra görünəcək ({{ $contact->phone }}).">?</span></label>
                            <select name="role" class="select">
                                <option value="Müştəri">Müştəri</option>
                                <option value="Avtoyuma">Avtoyuma</option>
                                <option value="Detailing">Detailing</option>
                            </select>
                        </div>
                        <div class="input-area">
                            <label>Telefon nömrəsi:</label>
                            <input type="text" class="input" name="phone">
                        </div>
                        <div class="input-area">
                            <label>E-poçt ünvanı:</label>
                            <input type="text" class="input" name="email">
                        </div>
                        <div class="input-area">
                            <label>Şifrə:</label>
                            <input type="password" class="input" name="password">
                        </div>
                        <div class="input-area">
                            <label>Təkrar şifrə:</label>
                            <input type="password" class="input">
                        </div>
                        <div class="input-area">
                            <label>Bütün <a href="{{ route('web.contract') }}" style="font-weight: bold; color: #78BA47;">şərtlərlə</a> razılaşıram: </label>
                            <input type="checkbox" class="agreement">
                        </div>
                        <div class="input-area">
                            <button  class="button">Tamamla</button>
                        </div>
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

            let formData = new FormData(this);
            let route = $(this).attr('route');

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
                        text: response.message,
                        confirmButtonText: "OK"
                    }).then((result) => {
                        if ( result.isConfirmed ) {
                            window.location.href = '/account/login'
                        }
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: "error",
                        title: "Xəta baş verdi",
                        text: "Zəhmət olmasa bütün xanaları doldurun!",
                    });
                }
            });
        });
    });
</script>
@endsection