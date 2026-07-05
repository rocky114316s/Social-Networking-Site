<?php
include "config/config.php"; // Database connection

if (isset($_POST['delete_id']) && isset($_SESSION['username'])) {
    $post_id = mysqli_real_escape_string($con, $_POST['delete_id']);
    $username = $_SESSION['username'];

    // Step 1: Get the number of likes on the post before deleting
    $likes_query = mysqli_query($con, "SELECT likes FROM posts WHERE id='$post_id'");
    if ($likes_row = mysqli_fetch_assoc($likes_query)) {
        $post_likes = $likes_row['likes'];
    } else {
        echo "Error: Post not found.";
        exit();
    }

    // Step 2: Delete the post
    $query_delete_post = mysqli_query($con, "DELETE FROM posts WHERE id='$post_id'");

    // Step 3: Update the user's post count
    $query_update_posts = mysqli_query($con, "UPDATE users SET num_posts = num_posts - 1 WHERE username='$username'");

    // Step 4: Subtract the likes from the user's total like count
    $query_update_likes = mysqli_query($con, "UPDATE users SET num_likes = num_likes - $post_likes WHERE username='$username'");

    // Step 5: Check if all queries were successful
    if ($query_delete_post && $query_update_posts && $query_update_likes) {
        header("Location: profile.php?profile_username=" . $username);
        exit();
    } else {
        echo "Error: Unable to delete the post and update likes.";
    }
} else {
    echo "Invalid request.";
}
?>
