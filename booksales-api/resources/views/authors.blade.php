<!DOCTYPE html>
<html>
<head>
    <title>Daftar Penulis</title>
</head>
<body>
    <h1>Daftar Author</h1>
    <ul>
        @foreach ($authors as $item)
            <li>{{ $item['id'] }} - {{ $item['nama'] }} ({{ $item['negara'] }})</li>
        @endforeach
    </ul>
</body>
</html>
