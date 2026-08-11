<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
</head>
<body>
    <h1>Edit Produk</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li style="color: red;">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Kategori:</label><br>
            <select name="category_id">
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>
        <div>
            <label>Nama Produk:</label><br>
            <input type="text" name="name" value="{{ old('name', $product->name) }}">
        </div>
        <br>
        <div>
            <label>Harga (Rp):</label><br>
            <input type="number" name="price" value="{{ old('price', $product->price) }}">
        </div>
        <br>
        <div>
            <label>Stok:</label><br>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}">
        </div>
        <br>
        <button type="submit">Perbarui</button>
        <a href="{{ route('products.index') }}">Batal</a>
    </form>
</body>
</html>