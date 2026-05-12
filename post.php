<?php
session_start();
include "db.php";

if(!isset($_GET['id'])){
    die("Gönderi bulunamadı.");
}

$id = intval($_GET['id']);

$sql = "
SELECT posts.*, users.username
FROM posts
INNER JOIN users ON posts.user_id = users.id
WHERE posts.id = $id
";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0){
    die("Gönderi bulunamadı.");
}

$post = mysqli_fetch_assoc($result);

/* ---------- YORUM KAYDETME ---------- */
$comment_error   = "";
$comment_success = "";

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_content'])){
    if(!isset($_SESSION['user_id'])){
        $comment_error = "Yorum yapabilmek için giriş yapmalısınız.";
    } else {
        $content = trim($_POST['comment_content']);
        if($content === ""){
            $comment_error = "Yorum boş bırakılamaz.";
        } else {
            $user_id = intval($_SESSION['user_id']);
            $safe_content = mysqli_real_escape_string($conn, $content);
            $insert = "INSERT INTO comments (post_id, user_id, content) VALUES ($id, $user_id, '$safe_content')";
            if(mysqli_query($conn, $insert)){
                $comment_success = "Yorumunuz eklendi.";
            } else {
                $comment_error = "Yorum eklenirken bir hata oluştu.";
            }
        }
    }
}

/* ---------- YORUMLARI ÇEK ---------- */
$comments_sql = "
SELECT comments.*, users.username
FROM comments
INNER JOIN users ON comments.user_id = users.id
WHERE comments.post_id = $id
ORDER BY comments.created_at ASC
";
$comments_result = mysqli_query($conn, $comments_sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($post['title']); ?></title>
    <link rel="stylesheet" href="post.css">
</head>
<body>

<main class="container">

    <!-- GÖNDERI -->
    <div class="forum-box">
        <div class="forum-header">
            <div>Gönderi</div>
            <div>Yazar</div>
            <div>Tarih</div>
            <div>Kategori</div>
        </div>

        <div class="forum-item">
            <div class="info">
                <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
            </div>
            <div class="stats"><?php echo htmlspecialchars($post['username']); ?></div>
            <div class="stats"><?php echo $post['created_at']; ?></div>
            <div class="last"><?php echo htmlspecialchars($post['category']); ?></div>
        </div>
    </div>

    <!-- YORUMLAR -->
    <div class="comments-section">
        <h2 class="comments-title">Yorumlar</h2>

        <?php if(mysqli_num_rows($comments_result) === 0): ?>
            <p class="no-comments">Henüz yorum yapılmamış. İlk yorumu sen yap!</p>
        <?php else: ?>
            <div class="comments-list">
                <?php while($comment = mysqli_fetch_assoc($comments_result)): ?>
                    <div class="comment-item">
                        <div class="comment-avatar">
                            <?php echo strtoupper(mb_substr($comment['username'], 0, 1)); ?>
                        </div>
                        <div class="comment-body">
                            <div class="comment-meta">
                                <span class="comment-author"><?php echo htmlspecialchars($comment['username']); ?></span>
                                <span class="comment-date"><?php echo $comment['created_at']; ?></span>
                            </div>
                            <p class="comment-text"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <!-- YORUM FORMU -->
        <div class="comment-form-box">
            <h3 class="form-title">Yorum Yaz</h3>

            <?php if($comment_error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($comment_error); ?></div>
            <?php endif; ?>

            <?php if($comment_success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($comment_success); ?></div>
            <?php endif; ?>

            <?php if(isset($_SESSION['user_id'])): ?>
                <form method="POST" action="">
                    <textarea name="comment_content" class="comment-textarea" placeholder="Yorumunuzu yazın..." rows="4" required></textarea>
                    <button type="submit" class="comment-submit">Yorum Gönder</button>
                </form>
            <?php else: ?>
                <p class="login-notice">Yorum yapabilmek için <a href="giris.php">giriş yapın</a>.</p>
            <?php endif; ?>
        </div>
    </div>

</main>
</body>
</html>