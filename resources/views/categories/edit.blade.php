<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
</head>
<body>
    <h1>Edit Kategori</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li style="color: red;">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Nama Kategori:</label><br>
            <input type="text" name="name" value="{{ old('name', $category->name) }}">
        </div>
        <br>
        <button type="submit">Perbarui</button>
        <a href="{{ route('categories.index') }}">Batal</a>
    </form>
</body>
</html>