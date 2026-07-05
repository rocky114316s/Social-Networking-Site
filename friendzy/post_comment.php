<?php
require 'config/config.php';
include "includes/classes/Notification.php";

if (isset($_POST['postComment'])) {
    //session_start(); // Start the session to access session variables

    $userLoggedIn = $_SESSION['username']; // Get the logged-in user
    $post_id = $_POST['post_id'];
    $post_body = strip_tags($_POST['comment_body']); // Remove HTML tags
    $post_body = mysqli_real_escape_string($con, $post_body);
    $date_time_now = date("Y-m-d H:i:s");

    // Insert comment into database
    $insert_comment = mysqli_query($con, "INSERT INTO comments (body, added_by, date_added, post_id) VALUES ('$post_body', '$userLoggedIn', '$date_time_now', '$post_id')");

    // Handle notifications
    $post_query = mysqli_query($con, "SELECT * FROM posts WHERE id='$post_id'");
    $post_row = mysqli_fetch_array($post_query);
    $posted_to = $post_row['added_by'];

    if($posted_to != $userLoggedIn) {
        $notification = new Notification($con, $userLoggedIn);
        $notification->insertNotification($post_id, $posted_to, "comment");
    }

    // Notify users who have already commented
    $get_commenters = mysqli_query($con, "SELECT DISTINCT added_by FROM comments WHERE post_id='$post_id'");
    $notified_users = array();
    while ($row = mysqli_fetch_array($get_commenters)) {
        if($row['added_by'] != $posted_to && $row['added_by'] != $userLoggedIn && !in_array($row['added_by'], $notified_users)) {
            $notification = new Notification($con, $userLoggedIn);
            $notification->insertNotification($post_id, $row['added_by'], "comment_non_owner");
            $notified_users[] = $row['added_by'];
        }
    }

    // Fetch updated comments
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
