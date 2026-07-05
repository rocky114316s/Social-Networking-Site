<?php
include "config/config.php";
session_start();

if (isset($_GET['id'])) {
    $storyId = intval($_GET['id']);
    $username = $_SESSION['username'];

    // Ensure that the user deleting the story is the owner
    $query = mysqli_query($con, "SELECT * FROM stories WHERE id='$storyId' AND username='$username'");

    if (mysqli_num_rows($query) > 0) {
        // Delete story from database
        $deleteQuery = mysqli_query($con, "DELETE FROM stories WHERE id='$storyId'");

        if ($deleteQuery) {
            // Redirect to index.php or show success message
            header("Location: index.php");
            exit();
        } else {
            echo "Error deleting story.";
        }
    } else {
        echo "You do not have permission to delete this story.";
    }
} else {
    echo "Invalid request.";
}
?>
