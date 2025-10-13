<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Method POST</title>
</head>
<body>

    <form method="post">
        <label>Username</label><br>
        <input name="uname" type="text"><br>

        <label>Password</label><br>
        <input type="password" name="pwd"><br>

        <input type="submit" name="proses" value="Login">
    </form>

    <?php
    // Kode PHP untuk memproses form bisa ditulis di sini
    if (isset($_POST['proses'])) {
        $username = $_POST['uname'];
        $password = $_POST['pwd'];
        echo "Username: $username <br>";
        echo "Password: $password";
    }
    ?>
    
</body>
</html>