<?php
// Include database connection file
include("config//config.php");

// Check if a delete request is made
if (isset($_POST['delete'])) {
    // Retrieve the reel ID from the form
    $reel_id = mysqli_real_escape_string($con, $_POST['delete']);

    // Fetch the reel path from the database
    $query = mysqli_query($con, "SELECT video_path FROM reels WHERE id='$reel_id'");
    if ($row = mysqli_fetch_array($query)) {
        $reel_path = $row['reel_path'];

        // Delete the reel record from the database
        $delete_query = mysqli_query($con, "DELETE FROM reels WHERE id='$reel_id'");
        $update=mysqli_query($con,"UPDATE users SET num_posts=num_posts-1");

        if ($delete_query) {
            // Remove the reel file from the server
            if (file_exists($reel_path)) {
                unlink($reel_path);
            }

            // Redirect back to the profile page
            header("Location: profile.php?profile_username=" . $_SESSION['username']);
            exit;
        } else {
            echo "Error deleting reel: " . mysqli_error($con);
        }
    } else {
        echo "Reel not found.";
    }
} else {
    echo "Invalid request.";
}
?>
