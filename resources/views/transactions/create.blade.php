<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
</head>
<body>
    <h1>Tambah Transaksi Baru</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li style="color: red;">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf
        <h3>Pilih Produk dan Qty:</h3>
        
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>Pilih</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok Tersedia</th>
                    <th>Qty Beli</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $product)
                    <tr>
                        <td>
                            <input type="checkbox" name="items[{{ $index }}][product_id]" value="{{ $product->id }}">
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <input type="number" name="items[{{ $index }}][qty]" value="1" min="1">
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada produk tersedia. Silakan tambahkan produk terlebih dahulu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <br>
        <button type="submit">Simpan Transaksi</button>
        <a href="{{ route('transactions.index') }}">Batal</a>
    </form>
</body>
</html>