<?php
include "db.php";

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $kontrol = "SELECT * FROM users WHERE username='$username' OR email='$email'";
    $sonuc = mysqli_query($conn, $kontrol); // veri tabanındakiş verileri kontrol eder kullanıcı var mı diye

    if(mysqli_num_rows($sonuc) > 0){
        echo "Bu kullanıcı zaten kayıtlı!";
    }else{

        $sql = "INSERT INTO users(username,email,password)
                VALUES('$username','$email','$password')";

        if(mysqli_query($conn,$sql)){
            header("Location: giris.php");
        }else{
            echo "Hata oluştu";
        } // kullanıcı varsa kayıt olmaz yoksa veri tabanına kontrol eder ve giriş sayfasına yönlendirir
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol</title>
    <link rel="stylesheet" href="kayitol.css">
</head>
<body>

<div class="register-container">
    <div class="register-box">

        <h2>Kayıt Ol</h2>

        <form method="POST">

            <input type="text"
                   name="username"
                   placeholder="Kullanıcı Adı"
                   required>

            <input type="email"
                   name="email"
                   placeholder="Email"
                   required>

            <input type="password"
                   name="password"
                   placeholder="Şifre"
                   required>

            <button type="submit" name="register">
                Kayıt Ol
            </button>

        </form>

        <p>
            Zaten hesabın var mı?
            <a href="giris.php">Giriş Yap</a>
        </p>

    </div>
</div>

</body>
</html>