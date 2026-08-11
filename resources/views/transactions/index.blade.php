<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Transaksi</title>
</head>
<body>
    <h1>Daftar Transaksi</h1>

    @if(session('success'))
        <p><strong>{{ session('success') }}</strong></p>
    @endif

    <p>
        <a href="{{ route('transactions.create') }}">Tambah Transaksi Baru</a> | 
        <a href="{{ route('products.index') }}">Kelola Produk</a> | 
        <a href="{{ route('categories.index') }}">Kelola Kategori</a>
    </p>

    <hr>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>No. Invoice</th>
                <th>Detail Barang (Qty x Harga)</th>
                <th>Total Harga</th>
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $trx)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $trx->invoice_number }}</td>
                    <td>
                        <ul>
                            @foreach($trx->details as $detail)
                                <li>{{ $detail->product->name ?? 'Produk Dihapus' }} ({{ $detail->qty }} x Rp {{ number_format($detail->price, 0, ',', '.') }})</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                    <td>{{ $trx->created_at }}</td>
                    <td>
                        <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus transaksi ini? Stok akan dikembalikan.')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>