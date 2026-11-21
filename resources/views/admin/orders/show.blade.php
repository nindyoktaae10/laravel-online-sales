@extends('layouts.admin')

@section('title', $order->code)

@section('content')

<h1>{{ $order->code }}</h1>

<div class="grid">

    <div class="card">
        <h3>Pelanggan</h3>

        <p>
            {{ $order->user->name }}<br>
            {{ $order->recipient_name }}<br>
            {{ $order->phone }}
        </p>

        <p>{{ $order->address }}</p>
    </div>

    <div class="card">
        <h3>Pengiriman</h3>

        <p>
            {{ $order->shipping_courier }} -
            {{ $order->shipping_service }}<br>
            {{ $order->shipping_eta }}
        </p>

        <p>
            Status:
            <strong>{{ strtoupper($order->status) }}</strong>
        </p>
    </div>

</div>

<div class="card">

    <table>
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>

        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>

                <td>
                    Rp{{ number_format($item->price, 0, ',', '.') }}
                </td>

                <td>{{ $item->quantity }}</td>

                <td>
                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                </td>
            </tr>
        @endforeach
    </table>

    <p>
        Subtotal:
        Rp{{ number_format($order->subtotal, 0, ',', '.') }}
    </p>

    <p>
        Ongkir:
        Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}
    </p>

    <h3>
        Total:
        Rp{{ number_format($order->grand_total, 0, ',', '.') }}
    </h3>

</div>

{{-- AKSI ADMIN --}}
<div class="card">

    <h3>Aksi Admin</h3>

    {{-- VALIDASI PESANAN --}}
    @if($order->status === 'pending')

        <form method="POST"
              action="{{ route('admin.orders.confirm', $order) }}"
              style="margin-bottom: 10px;">

            @csrf
            @method('PATCH')

            <button class="btn" type="submit">
                Validasi Pesanan
            </button>

        </form>

    @endif


    {{-- BATALKAN PESANAN --}}
    @if(in_array($order->status, ['pending', 'confirmed']))

        <form method="POST"
              action="{{ route('admin.orders.cancel', $order) }}"
              style="margin-bottom: 10px;">

            @csrf
            @method('PATCH')

            <button class="btn btn-danger" type="submit">
                Batalkan & Kembalikan Stok
            </button>

        </form>

    @endif


    {{-- UPDATE STATUS --}}
    @if(in_array($order->status, ['confirmed', 'processed', 'shipped']))

        <form method="POST"
              action="{{ route('admin.orders.status', $order) }}">

            @csrf
            @method('PATCH')

            <select name="status" required>

                @if($order->status === 'confirmed')
                    <option value="processed">Processed</option>

                @elseif($order->status === 'processed')
                    <option value="shipped">Shipped</option>

                @elseif($order->status === 'shipped')
                    <option value="completed">Completed</option>

                @endif

            </select>

            <button class="btn" type="submit">
                Update Status
            </button>

        </form>

    @endif


    {{-- PESAN STATUS AKHIR --}}
    @if($order->status === 'completed')

        <p>Pesanan telah selesai.</p>

    @elseif($order->status === 'cancelled')

        <p>Pesanan telah dibatalkan.</p>

    @endif

</div>

@endsection