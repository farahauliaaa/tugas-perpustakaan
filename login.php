// NIM      : 250102040
// NAMA     : Farah Aulia Rahman
// KELAS    : TI-2B

<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="proses_login.php" method="POST">
        <label>username</label><br>
        <input type="text" name="username" maxlength="50" required autofocus>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" maxlength="100" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>