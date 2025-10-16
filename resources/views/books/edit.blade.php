<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f9; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #444; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { display: inline-block; padding: 10px 15px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn-back { background-color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Buku</h1>
        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Judul:</label>
                <input type="text" name="title" value="{{ $book->title }}" required>
            </div>
            <div class="form-group">
                <label>Penulis:</label>
                <input type="text" name="author" value="{{ $book->author }}" required>
            </div>
            <div class="form-group">
                <label>Deskripsi:</label>
                <textarea name="description" rows="4">{{ $book->description }}</textarea>
            </div>
            <button type="submit" class="btn">Update</button>
            <a href="{{ route('books.index') }}" class="btn btn-back">Kembali</a>
        </form>
    </div>
</body>
</html>