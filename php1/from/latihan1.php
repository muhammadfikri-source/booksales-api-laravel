<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>method get</title>
</head>
<body>
    <form method ="get">
<label >nama lengkap</label> <br>
<input type="text" name ="namefull"><br>

<label >alamat rumah</label><br>
<textarea name="alamat" ></textarea><br>

<input type="submit" name="proses" value ="kirim">

    </form>

    <?php 
    $fname = $_GET['namefull'];
    $alamat = $_GET['alamat'];
    $tombol = $_GET['proses'];

    echo "name : $fname <br> alamat : $alamat ";
    ?>
</body>
</html>