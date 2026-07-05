<?php
require 'config/config.php';

if (isset($_POST['post_id'])) {
    $post_id = $_POST['post_id'];

    // Fetch comments from the database
    $comments_query = mysqli_query($con, "SELECT * FROM comments WHERE post_id='$post_id' ORDER BY date_added DESC");
    $comments_html = '';

    while ($comment = mysqli_fetch_array($comments_query)) {
        $comment_body = $comment['body'];
        $comment_by = $comment['added_by'];
        $comment_date = $comment['date_added'];

        // Fetch user details
        $user_query = mysqli_query($con, "SELECT first_name, last_name FROM users WHERE username='$comment_by'");
        $user = mysqli_fetch_array($user_query);
        $comment_user_name = $user['first_name'] . " " . $user['last_name'];

        $comments_html .= "<div class='comment mb-2'>
            <strong>{$comment_user_name}</strong> <small class='text-muted'>{$comment_date}</small>
            <p>{$comment_body}</p>
        </div>";
    }

    echo $comments_html;
}
?>
