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
                        <h5 class="card-title">Sifarişçi haqqında</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><b>Ad:</b> {{ $item->user->first_name }} {{ $item->user->last_name }}</li>
                            <li class="list-group-item"><b>Email:</b> {{ $item->user->email }}</li>
                            <li class="list-group-item"><b>Telefon:</b> {{ $item->user->phone }}</li>
                            <li class="list-group-item"><b>Unvan:</b> {{ $item->user->deliveryDetail->address }}</li>
                            <li class="list-group-item"><b>Seher:</b> {{ $item->user->deliveryDetail->city }}</li>
                            <li class="list-group-item"><b>Rayon:</b> {{ $item->user->deliveryDetail->region }}</li>
                            <li class="list-group-item"><b>Not:</b> {{ $item->note }}</li>
                            <li class="list-group-item">
                                <b>Çatdırılma üsulu:</b>
                                {{
                                    match($item->delivery_type_id) {
                                        1 => 'Kuryer',
                                        2 => 'Express kuryer',
                                        3 => 'Poçt',
                                        default => 'Təyin olunmayıb'
                                    }
                                }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Məhsullar</h5>
                        @php
                        $dp = match($item->delivery_type_id) {
                            1 => 6.00,
                            2 => 10.00,
                            3 => 0,
                            default => 0
                        };
                        @endphp
                        <ul class="list-group list-group-flush mb-3">
                            @foreach( $item->items as $orderItem )
                            <li class="list-group-item">
                                {{ $orderItem->product->part_code }} / {{ $orderItem->product->title }} - <b>{{ $orderItem->quantity }} x {{
                                    $item->user->is_special == 1
                                    ? $orderItem->product->special_price
                                    : $orderItem->product->discounted_pruce ?? $orderItem->product->sale_price
                                }}</b>
                            </li>
                            @endforeach
                        </ul>
                        <b>Order dəyəri: {{ $item->total_amount }} AZN </b>
                        @if( $item->total_amount < 50 )
                        <br>
                        <b>Kuryer xidməti: {{ $dp }} AZN </b>
                        @endif
                        <br>
                        <b>Umumi: {{ $item->total_amount + $dp }} AZN </b>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Status</h5>
                        <select class="form-select" id="status">
                            <option value="0" @if( $item->status == 0 ) selected @endif>Qəbul olundu</option>
                            <option value="1" @if( $item->status == 1 ) selected @endif>Yığılır</option>
                            <option value="2" @if( $item->status == 2 ) selected @endif>Çatdırılır</option>
                            <option value="3" @if( $item->status == 3 ) selected @endif>Müştəri tərəfdən imtina</option>
                            <option value="4" @if( $item->status == 4 ) selected @endif>Mağaza tərəfdən imtina</option>
                            <option value="5" @if( $item->status == 5 ) selected @endif>Çatdırıldı</option>
                        </select>
                        <button class="btn btn-primary mt-3" id="update" route="{{ route('admin.order.update', ['order_id' => $item->id]) }}">Yadda saxla</button>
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
        $('#update').click(function() {
            let route = $(this).attr('route');
            let status = $('#status').val();

            $.ajax({
                method: 'POST',
                url: route,
                data: JSON.stringify({
                    status: status
                }),
                contentType: 'application/json',
                success:function(response){
                    Swal.fire({
                        icon: "success",
                        title: "Uğurlu",
                        text: response.message,
                        confirmButtonText: "OK"
                    }).then((result) => {
                        if ( result.isConfirmed ) {
                            window.location.href = response.redirect_url;
                        }
                    });
                },
            });
        });
    });
</script>
@endsection