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
                <form onsubmit="return false" class="form" route="{{ route('web.account.auth') }}">
                    @csrf
                    <div class="form-header">
                        <ul>
                            <li>
                                <a>E-poçt ilə daxil ol</a>
                            </li>
                        </ul>
                    </div>
                    <div class="form-body">
                        <div class="input-area">
                            <input type="text" placeholder="E-poçt" class="input" name="email">
                        </div>
                        <div class="input-area">
                            <input type="password" placeholder="Şifrə" class="input" name="password">
                        </div>
                        <div class="input-area">
                            <button class="button">Daxil ol</button>
                            <br>
                            <a href="#" class="forgot-password">Şifrənizi unutmusunuz?</a>
                        </div>
                    </div>
                    <div class="form-footer">
                        <div>
                            <p>Əgər hesabınız yoxdursa — <a href="{{ route('web.account.registration') }}">qeydiyyatdan keçin</a></p>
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
                    window.location.href = '/';
                },
                error: function() {
                    Swal.fire({
                        icon: "error",
                        title: "Xəta baş verdi",
                        text: "İstifadəçi adı və ya şifrə yalnışdır",
                    });
                }
            });
        });
    });
</script>
@endsection