<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Aplikasi Nabung</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>


<div class="login-container">
    <body class="login-page">
    <img src="images/ky&mt.jpg" class="logo" alt="Logo Aplikasi">

    <h2>Login dulu kakak</h2>

    <?php if (isset($_GET['error'])) { ?>
        <p class="error">Username atau Password salah boss!</p>
    <?php } ?>

    <form action="proses_login.php" method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
