<?php
session_start();
include "db.php";

$kullanici = isset($_SESSION['username']);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Son Gönderiler</title>
    <link rel="stylesheet" href="songonderiler.css">
</head>
<body>

<header class="navbar">
    <nav>

        <a href="anasayfa.php">
            Ana Sayfa
        </a>

        <a href="songonderiler.php" class="active">
            Son Gönderiler
        </a>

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

    <div class="page-title">

        <div class="title-group">
            <h1>Son Gönderiler</h1>
            <p>Forumdaki en yeni paylaşımlar</p>
        </div>

        <?php if($kullanici){ ?>

            <a href="gonderiekle.php" class="post-btn">
                + Gönderi Ekle
            </a>

        <?php } ?>

    </div>

    <div class="posts-box">

        <?php

        $sql = "
        SELECT posts.*, users.username
        FROM posts
        INNER JOIN users
        ON posts.user_id = users.id
        ORDER BY posts.created_at DESC
        ";

        $sonuc = mysqli_query($conn, $sql);

        if(mysqli_num_rows($sonuc) > 0){

            while($post = mysqli_fetch_assoc($sonuc)){

        ?>

        <div class="post-card">

            <div class="post-left">

                <div class="category">
                    <?php echo htmlspecialchars($post['category']); ?>
                </div>

                <h2>
                    <a href="post.php?id=<?php echo $post['id']; ?>" class="post-title">
                 <?php echo htmlspecialchars($post['title']); ?>
                    </a>
                </h2>
                <p>
                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </p>

            </div>

            <div class="post-right">

                <span class="author">
                    <?php echo htmlspecialchars($post['username']); ?>
                </span>

                <span class="time">
                    <?php echo $post['created_at']; ?>
                </span>

                <span class="comments">
                    0 yorum
                </span>

            </div>

        </div>

        <?php

            }

        } else {

        ?>

        <div class="empty-post">

            <h2>
                Henüz gönderi yok
            </h2>

            <p>
                İlk gönderiyi paylaşan sen ol.
            </p>

        </div>

        <?php } ?>

    </div>

</main>

</body>
</html>