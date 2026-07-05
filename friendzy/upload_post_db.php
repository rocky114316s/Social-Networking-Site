<?php
include("includes/header.php");

if (isset($_POST['post'])) {
    $post_body = $_POST['caption'];
    $user_to = $_SESSION['username']; // Assuming the post is meant for the current user's profile
    $date_added = date("Y-m-d H:i:s");

    // Handle file upload
    $image_path = "";
    if (isset($_FILES['post_image']['name']) && $_FILES['post_image']['name'] != "") {
        $target_dir = "";
        $target_file = $target_dir . basename($_FILES['post_image']['name']);
        move_uploaded_file($_FILES['post_image']['tmp_name'], $target_file);
        $image_path = $target_file;
    }
$query_post_num = mysqli_query($con, "SELECT * FROM posts");
if ($query_post_num && mysqli_num_rows($query_post_num) == 0) {
    $alter_id = mysqli_query($con, "ALTER TABLE users AUTO_INCREMENT = 1");
} else {
    echo "Error fetching users: " . mysqli_error($con);
}
    // Insert post into posts table
$query = "INSERT INTO posts (body, added_by, user_to, date_added, image_path) VALUES ('$post_body', '$userLoggedIn','$user_to','$date_added','$image_path')";
mysqli_query($con, $query);

// Update num_posts for the logged-in user
$query2 = "UPDATE users SET num_posts = num_posts + 1 WHERE username = '$userLoggedIn'";
mysqli_query($con, $query2);
header("Location: index.php");
}
?>
