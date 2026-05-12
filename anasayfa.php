<?php
session_start();
include "db.php";

$kullanici = isset($_SESSION['username']); // kullanıcı girişini kontrol eder 
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="anasayfa.css">
</head>
<body>

<header class="navbar">

    <nav>
        <a href="anasayfa.php" class="active">Ana Sayfa</a>
        <a href="gonderiler.php">Gönderiler</a>
    </nav>

    <div class="actions">

        <?php if($kullanici){ ?>

            <span class="welcome">
                Hoşgeldin,
                <?php echo $_SESSION['username']; ?>
            </span>

            <a href="cikis.php" class="register">
                Çıkış Yap
            </a>

        <?php } else { ?>

            <a href="giris.php" class="login">
                Giriş
            </a>

            <a href="kayitol.php" class="register">
                Kayıt Ol
            </a>

        <?php } ?>

    </div>

</header>

<main class="container">

    <div class="forum-box">

        <div class="forum-header">

            <span>Forum Gönderileri</span>

          
        </div>

        <?php

        $sql = "
        SELECT posts.*, users.username
        FROM posts
        INNER JOIN users
        ON posts.user_id = users.id
        ORDER BY posts.created_at DESC
        LIMIT 5
        ";    // eklenen 

        $sonuc = mysqli_query($conn, $sql);

        if(mysqli_num_rows($sonuc) > 0){

            while($post = mysqli_fetch_assoc($sonuc)){

        ?>

      <div class="forum-item">

    <div class="info">
<h2>
    <a href="post.php?id=<?php echo $post['id']; ?>" class="post-title">
        <?php echo htmlspecialchars($post['title']); ?>
    </a>
</h2>

        <p>
            <?php echo htmlspecialchars($post['content']); ?>
        </p>

    </div>

    <div class="stats">
        <?php echo htmlspecialchars($post['category']); ?>
    </div>

    <div class="stats">
        <?php echo htmlspecialchars($post['username']); ?>
    </div>

    <div class="last">
        <?php echo $post['created_at']; ?>
    </div>

</div>
        <?php

            }

        } else {

        ?>

        <div class="forum-item">

            <div class="info">

                <h3>
                    Henüz gönderi yok
                </h3>

                <p>
                    İlk gönderiyi paylaşan sen ol.
                </p>

            </div>

        </div>

        <?php } ?>

    </div>

</main>