<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>selamat datang</title>
</head>
<body>
    <h1>heloo word</h1>
    <p>selmat datang di booksales</p>

     @foreach ($books as $item)
    <ul>
        <li>Judul: {{ $item['judul'] }}</li>
        <li>Penerbit: {{ $item['penerbit'] }}</li>
        <li>Pengarang: {{ $item['pengarang'] }}</li>
        <li>Harga: Rp {{ number_format($item['harga'], 0, ',', '.') }}</li>
    </ul>
    @endforeach
</body>
</html>