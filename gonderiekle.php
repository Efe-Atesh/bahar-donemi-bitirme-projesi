<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
    header("Location: giris.php");
    exit();
} // kullanıcı girişini kontrol eder ona göre giriş sayfasına yönlendirir

$username = $_SESSION['username'];

$kullaniciSorgu = mysqli_query($conn,
"SELECT * FROM users WHERE username='$username'");

$user = mysqli_fetch_assoc($kullaniciSorgu);

$user_id = $user['id'];

if(isset($_POST['paylas'])){

    $category = $_POST['category'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "
    INSERT INTO posts(user_id,category,title,content)
    VALUES('$user_id','$category','$title','$content')
    ";

    if(mysqli_query($conn,$sql)){

        header("Location: gonderiler.php");

    }else{

        echo "Gönderi paylaşılırken hata oluştu.";

    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gönderi Ekle</title>

    <style>

        body{
            background:#0f172a;
            font-family:Arial;
            color:white;
        }

        .container{
            width:500px;
            margin:50px auto;
            background:#1e293b;
            padding:30px;
            border-radius:10px;
        }

        input,
        textarea,
        select{
            width:100%;
            padding:12px;
            margin-top:10px;
            margin-bottom:20px;
            border:none;
            border-radius:6px;
            background:#334155;
            color:white;
        }

        textarea{
            height:150px;
            resize:none;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:6px;
            background:#2563eb;
            color:white;
            font-size:16px;
            cursor:pointer;
        }

    </style>

</head>
<body>

<div class="container">

    <h2>Gönderi Oluştur</h2>

    <form method="POST">

        <select name="category" required>

            <option value="">
                Kategori Seç
            </option>

            <option value="Genel Sohbet">
                Genel Sohbet
            </option>

            <option value="Teknoloji">
                Teknoloji
            </option>

            <option value="Oyun">
                Oyun
            </option>

            <option value="Sorular & Cevaplar">
                Sorular & Cevaplar
            </option>

            <option value="Fikirler & Öneriler">
                Fikirler & Öneriler
            </option>

        </select>

        <input type="text"
               name="title"
               placeholder="Başlık"
               required>

        <textarea
            name="content"
            placeholder="Gönderi içeriği"
            required></textarea>

        <button type="submit" name="paylas">
            Gönderiyi Paylaş
        </button>

    </form>

</div>

</body>
</html>