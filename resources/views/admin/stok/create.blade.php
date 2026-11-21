<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Stok Masuk</title>
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">

    <style>
        body {
            background: #f5f7f2;
            font-family: Arial, sans-serif;
            padding: 30px;
            color: #26352d;
        }

        .container {
            max-width: 750px;
            margin: 20px auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce3dc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 90px;
        }

        button, .back {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
        }

        button {
            background: #426f50;
            color: white;
        }

        .back {
            background: #edf1ed;
            color: #35463a;
        }

        .error {
            color: #c0392b;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Stok Masuk</h1>
    <p>Masukkan data stok produk yang baru diterima.</p>

    <div class="card">

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.stock.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="product_id">Pilih Produk</label>
                <select name="product_id" id="product_id" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="quantity">Jumlah Stok Masuk</label>
                <input type="number" name="quantity" id="quantity"
                    min="1" value="{{ old('quantity') }}"
                    placeholder="Contoh: 50" required>
            </div>

            <div class="form-group">
                <label for="unit_cost">Biaya Satuan (Rp)</label>
                <input type="number" name="unit_cost" id="unit_cost"
                    min="0" step="0.01" value="{{ old('unit_cost') }}"
                    placeholder="Contoh: 150000">
            </div>

            <div class="form-group">
                <label for="reference">Nomor Referensi</label>
                <input type="text" name="reference" id="reference"
                    value="{{ old('reference') }}"
                    placeholder="Contoh: INV-001">
            </div>

            <div class="form-group">
                <label for="movement_at">Tanggal Stok Masuk</label>
                <input type="datetime-local" name="movement_at"
                    id="movement_at" value="{{ old('movement_at') }}">
            </div>

            <div class="form-group">
                <label for="note">Catatan</label>
                <textarea name="note" id="note"
                    placeholder="Tambahkan keterangan stok masuk">{{ old('note') }}</textarea>
            </div>

            <button type="submit">Simpan Stok</button>
            <a href="{{ route('admin.stock.index') }}" class="back">Kembali</a>

        </form>

    </div>
</div>

</body>
</html>