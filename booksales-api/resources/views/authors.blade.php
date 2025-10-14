<!DOCTYPE html>
<html>
<head>
    <title>Daftar Penulis</title>
</head>
<body>
    <h1>Daftar Penulis</h1>
<ul>
    @foreach ($authors as $author)
        <li>{{ $author->name }} ({{ $author->email }}) - Jumlah Buku: {{ $author->books->count() }}</li>
    @endforeach
</ul>

    </ul>
</body>
</html>
