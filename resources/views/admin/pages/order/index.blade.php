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
                        <h5 class="card-title">Cədvəl</h5>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Sifarişçi</th>
                                    <th scope="col">Çatdırılma</th>
                                    <th scope="col">Çatdırılma dəyəri</th>
                                    <th scope="col">Dəyər</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Ödəmə üsulu</th>
                                    <th scope="col">Tarix</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach( $items as $item )
                                <tr>
                                    <th scope="row">{{ $item->id }}</th>
                                    <td>{{ $item->user->first_name }} {{ $item->user->last_name }}</td>
                                    <td>
                                        {{
                                            match($item->delivery_type_id) {
                                                1 => 'Kuryer',
                                                2 => 'Express kuryer',
                                                3 => 'Poçt',
                                                default => 'Təyin olunmayıb'
                                            }
                                        }}
                                    </td>
                                    <td>
                                        {{
                                            match($item->delivery_type_id) {
                                                1 => '6.00',
                                                2 => '10.00',
                                                3 => '0.00',
                                                default => ''
                                            }
                                        }}
                                    </td>
                                    <td>{{ $item->total_amount }} AZN</td>
                                    <td>
                                        @if( $item->status == 0 )
                                        <span class="badge bg-secondary">Qəbul olundu</span>
                                        @elseif( $item->status == 1 )
                                        <span class="badge bg-dark">Yığılır</span>
                                        @elseif( $item->status == 2 )
                                        <span class="badge bg-primary">Çatdırılır</span>
                                        @elseif( $item->status == 3 )
                                        <span class="badge bg-warning">Müştəri tərəfdən imtina</span>
                                        @elseif( $item->status == 4 )
                                        <span class="badge bg-danger">Mağaza tərəfdən imtina</span>
                                        @elseif( $item->status == 5 )
                                        <span class="badge bg-success">Çatdırıldı</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->payment_type }}</td>
                                    <td>{{ $item->created_at }}</td>
                                    <td>
                                        <a href="{{ route('admin.order.view', ['order_id' => $item->id]) }}">Bax</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@include('admin.layouts.footer')
@endsection