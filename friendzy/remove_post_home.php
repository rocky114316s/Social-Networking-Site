<?php
require 'config/config.php';

if(isset($_POST['post_id'])) {
    $post_id = $_POST['post_id'];

    // Ensure the post exists and is not already deleted
    $query = mysqli_query($con, "SELECT added_by FROM posts WHERE id='$post_id' AND deleted='no'");
    if(mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_array($query);
        $added_by = $row['added_by'];

        // Only allow the post to be deleted if the user is the one who added it
        if($added_by == $userLoggedIn) {
            $delete_query = mysqli_query($con, "UPDATE posts SET deleted='yes' WHERE id='$post_id'");
            if($delete_query) {
                echo "Success";
            } else {
                echo "Failed to delete post";
            }
        } else {
            echo "Unauthorized";
        }
    } else {
        echo "Post not found or already deleted";
    }
} else {
    echo "No post ID provided";
}
?>
