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
                        <form class="row g-3" method="POST" onsubmit="return false" route="{{ route('admin.blog.update', ['blog_id' => $item->id]) }}">
                            <div class="col-12">
                                <label class="form-label">Başlıq</label>
                                <input type="text" class="form-control" name="title" value="{{ $item->title }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Şəkil</label>
                                <input type="hidden" name="image" id="file-src" value="{{ $item->image }}">
                                <input type="file" id="file" class="form-control" route="{{ route('admin.upload') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Məzmun</label>
                                <div id="editor" style="height: 200px;">{!! $item->content !!}</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Youtube link</label>
                                <input type="text" class="form-control" name="video_url" value="{{ $item->video_url }}">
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
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    $(document).ready(function() {
        const quill = new Quill('#editor', {
            theme: 'snow'
        });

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

            formData.append('content', quill.root.innerHTML);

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