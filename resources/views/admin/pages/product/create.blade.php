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
        <form id="productForm" onsubmit="return false" route="{{ route('admin.product.store') }}">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Məhsul detalları</h5>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Məhsul şəkli</label>
                                    <input type="hidden" name="image" id="file-src">
                                    <input type="file" id="file" class="form-control" route="{{ route('admin.upload') }}">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Məhsul kodu</label>
                                    <input type="text" class="form-control" name="part_code">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Stok</label>
                                    <input type="text" class="form-control" name="stock" value="1">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Variasiya</label>
                                    <input type="text" class="form-control" name="variation">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Başlıq</label>
                                    <input type="text" class="form-control" name="title">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Məzmun</label>
                                    <div id="editor" style="height: 200px;"></div>
                                </div>
                                <div class="col-4">
                                    <label class="form-label">İlkin qiymət</label>
                                    <input type="text" class="form-control" name="initial_price">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Satış qiymət</label>
                                    <input type="text" class="form-control" name="sale_price">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Xüsusi qiymət</label>
                                    <input type="text" class="form-control" name="special_price">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Endirimli qiymət</label>
                                    <input type="text" class="form-control" name="discounted_price">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Bonus</label>
                                    <input type="text" class="form-control" name="bonus">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Youtube link</label>
                                    <input type="text" class="form-control" name="video_url">
                                </div>
                                <div class="text-center mt-3">
                                    <button type="submit" class="btn btn-primary">Paylaş</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Parametrlər</h5>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Brend</label>
                                    <select class="form-select" name="brand_id" required>
                                        <option value="">Seçin</option>
                                        @foreach( $brands as $brand )
                                        <option value="{{ $brand->id }}">{{ $brand->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-12">
                                    <label class="form-label">Kateqoriya</label>
                                    <select class="form-select" name="category_id" id="category_id" route="{{ route('admin.api.custom_fields') }}" required>
                                        <option value="">Seçin</option>
                                        @foreach( $categories as $category )
                                        <option value="{{ $category->id }}">@if(!is_null($category->parent_id))&nbsp;&nbsp;@endif{{ $category->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-3" id="fields"></div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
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

    $('#category_id').change(function() {
        let categoryId = $(this).val();
        let route = $(this).attr('route');
        let fields = $('#fields');

        fields.html('');

        if (!categoryId) return;

        $.ajax({
            method: 'GET',
            url: `${route}?category_id=${categoryId}`,
            success: function(response) {
                const items = response.data.items;

                for (const item of items) {
                    let optionsHtml = '<option value="">Seçin</option>';

                    for (const value of item.values) {
                        optionsHtml += `<option value="${value.id}">${value.title}</option>`;
                    }

                    fields.append(`
                        <div class="col-12 mt-3">
                            <label class="form-label">${item.title}</label>
                            <select class="form-select custom-field-select" 
                                    data-custom-field-id="${item.id}" 
                                    name="parameters[${item.id}][custom_field_value_id]">
                                ${optionsHtml}
                            </select>
                        </div>
                    `);
                }
            }
        });
    });

    $('#productForm').on('submit', function() {

        let route = $(this).attr('route');

        let data = {
            title: $('input[name="title"]').val(),
            category_id: $('select[name="category_id"]').val(),
            brand_id: $('select[name="brand_id"]').val(),
            image: $('input[name="image"]').val(),
            part_code: $('input[name="part_code"]').val(),
            description: quill.root.innerHTML,
            initial_price: $('input[name="initial_price"]').val(),
            sale_price: $('input[name="sale_price"]').val(),
            special_price: $('input[name="special_price"]').val(),
            discounted_price: $('input[name="discounted_price"]').val(),
            stock: $('input[name="stock"]').val(),
            bonus: $('input[name="bonus"]').val(),
            variation: $('input[name="variation"]').val(),
            video_url: $('input[name="video_url"]').val(),
            parameters: []
        };

        $('.custom-field-select').each(function() {
            const custom_field_id = $(this).data('custom-field-id');
            const custom_field_value_id = $(this).val();

            if (custom_field_value_id) {
                data.parameters.push({
                    custom_field_id: custom_field_id,
                    custom_field_value_id: parseInt(custom_field_value_id)
                });
            }
        });

        $.ajax({
            url: route,
            type: 'POST',
            data: JSON.stringify(data),
            contentType: 'application/json',
            processData: false, 
            success: function (response) {
                window.location.href = response.redirect_url;
            }
        });
    });
});
</script>
@endsection