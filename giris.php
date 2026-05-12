<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $sonuc = mysqli_query($conn, $sql);

    if(mysqli_num_rows($sonuc) > 0){

        $user = mysqli_fetch_assoc($sonuc);

        if(password_verify($password, $user['password'])){

            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id']  = $user['id'];

            header("Location: anasayfa.php");

        }else{
            echo "Şifre yanlış!";
        }

    }else{
        echo "Kullanıcı bulunamadı!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>
    <link rel="stylesheet" href="giris.css">
</head>
<body>

<div class="login-container">
    <div class="login-box">

        <h2>Giriş Yap</h2>

        <form method="POST">

            <input type="text"
                   name="username"
                   placeholder="Kullanıcı Adı"
                   required>

            <input type="password"
                   name="password"
                   placeholder="Şifre"
                   required>

            <button type="submit" name="login">
                Giriş Yap
            </button>

        </form>

        <p>
            Hesabın yok mu?
            <a href="kayitol.php">Kayıt Ol</a>
        </p>

    </div>
</div>

</body>
</html>