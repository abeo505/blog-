<?php
// like_system.php: Modular like system for posts
// Usage: include this file and call render_like_button($post, $conn, $userId)

function render_like_button($post, $conn, $userId) {
    $likeCount = $conn->query("SELECT COUNT(*) as cnt FROM likes WHERE post_id = " . $post['id'])->fetch_assoc()['cnt'];
    $liked = false;
    if ($userId) {
        $liked = $conn->query("SELECT 1 FROM likes WHERE post_id = " . $post['id'] . " AND user_id = " . $userId)->fetch_assoc();
    }
    // Only show like button if not the post author
    if ($userId && $post['user_id'] != $userId) {
        echo '<form method="POST" action="index.php#post' . $post['id'] . '" style="display:inline;">';
        echo '<input type="hidden" name="like_post_id" value="' . $post['id'] . '">';
        echo '<button type="submit" class="btn btn-sm ' . ($liked ? 'btn-danger' : 'btn-outline-danger') . '" title="' . ($liked ? 'Unlike' : 'Like') . '">';
        echo '<span style="font-size:1.2em;vertical-align:middle;">' . ($liked ? '&#10084;&#65039;' : '&#9825;') . '</span> ' . $likeCount;
        echo '</button>';
        echo '</form>';
    }
}

function handle_like_action($conn, $userId) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['like_post_id']) && $userId) {
        $likePostId = intval($_POST['like_post_id']);
        $liked = $conn->query("SELECT 1 FROM likes WHERE post_id = $likePostId AND user_id = $userId")->fetch_assoc();
        if ($liked) {
            $conn->query("DELETE FROM likes WHERE post_id = $likePostId AND user_id = $userId");
        } else {
            $conn->query("INSERT IGNORE INTO likes (post_id, user_id) VALUES ($likePostId, $userId)");
        }
        // Redirect to avoid resubmission
        header("Location: index.php#post$likePostId");
        exit;
    }
}
