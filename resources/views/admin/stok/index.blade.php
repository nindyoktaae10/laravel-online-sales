<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Stok</title>

    <link rel="stylesheet" href="{{ asset('css/store.css') }}">

    <style>
        body {
            margin: 0;
            padding: 30px;
            background: #f5f7f2;
            font-family: Arial, sans-serif;
            color: #26352d;
        }

        .stock-container {
            max-width: 1150px;
            margin: 20px auto;
        }

        .stock-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .stock-header h1 {
            margin-bottom: 8px;
        }

        .stock-header p {
            color: #78847c;
        }

        .btn-add {
            background: #426f50;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }

        .stock-card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #edf3ed;
            padding: 15px;
            color: #426f50;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #edf0ed;
        }

        .badge {
            background: #e3f3e7;
            color: #347348;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #89948c;
            padding: 30px;
        }

        .success {
            background: #e3f3e7;
            color: #347348;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="stock-container">

    <div class="stock-header">
        <div>
            <h1>Manajemen Stok</h1>
            <p>Kelola dan pantau seluruh aktivitas stok produk.</p>
        </div>

        <a href="{{ route('admin.stock.create') }}" class="btn-add">
            + Tambah Stok Masuk
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="stock-card">

        <h3>Riwayat Pergerakan Stok</h3>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th>Biaya Satuan</th>
                    <th>Referensi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ $movement->movement_at }}</td>

                        <td>
                            {{ $movement->product->name ?? '-' }}
                        </td>

                        <td>
                            <span class="badge">
                                {{ $movement->type }}
                            </span>
                        </td>

                        <td>{{ $movement->quantity }}</td>

                        <td>
                            Rp {{ number_format($movement->unit_cost ?? 0, 0, ',', '.') }}
                        </td>

                        <td>{{ $movement->reference ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada riwayat pergerakan stok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $movements->links() }}
        </div>

    </div>
</div>

</body>
</html>