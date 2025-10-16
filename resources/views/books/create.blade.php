<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f9; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #444; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { display: inline-block; padding: 10px 15px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn-back { background-color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Buku Baru</h1>
        <form action="{{ route('books.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Judul:</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Penulis:</label>
                <input type="text" name="author" required>
            </div>
            <div class="form-group">
                <label>Deskripsi:</label>
                <textarea name="description" rows="4"></textarea>
            </div>
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('books.index') }}" class="btn btn-back">Kembali</a>
        </form>
    </div>
</body>
</html>