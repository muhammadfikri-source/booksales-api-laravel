<!DOCTYPE html>
<html>
<head>
    <title>Daftar Genre</title>
</head>
<body>
    <h1>Daftar Genre</h1>
    <ul>
        @foreach ($genres as $item)
            <li>{{ $item['id'] }} - {{ $item['nama'] }}</li>
        @endforeach
    </ul>
</body>
</html>
