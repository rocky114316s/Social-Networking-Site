<html>
<body>
<?php
// Start the session to handle user session data
session_start();
include("config/config.php");

if (isset($_FILES['reelVideo']) && isset($_POST['description'])) {
    $userId = $_SESSION['username']; // Assuming user ID is stored in session
    $description = mysqli_real_escape_string($con, $_POST['description']); // Sanitize input
    $targetDir = "uploads/reels/";

    // Ensure the directory exists
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Generate unique file name
    $videoFileName = uniqid() . basename($_FILES["reelVideo"]["name"]);
    $videoFile = $targetDir . $videoFileName;
    $uploadOk = 1;
    $videoFileType = strtolower(pathinfo($videoFile, PATHINFO_EXTENSION));

    // Check if the uploaded file is a video by file extension
    $allowedFormats = array("mp4", "avi", "mov", "3gp", "mpeg");
    if (!in_array($videoFileType, $allowedFormats)) {
        // Invalid file format - redirect back
        header("Location: profile.php?error=invalid_format");
        exit();
    }

    // Check file size (50MB limit)
    if ($_FILES["reelVideo"]["size"] > 50000000) { 
        // File too large - redirect back
        header("Location: profile.php?error=too_large");
        exit();
    }

    // If file passes validation checks
    if ($uploadOk == 0) {
        // Upload failed - redirect back
        header("Location: profile.php?error=upload_failed");
        exit();
    } else {
        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES["reelVideo"]["tmp_name"], $videoFile)) {
            // Insert into database with the path of the uploaded video (no trimming)
            $query = mysqli_query($con, "INSERT INTO reels (added_by, video_path, description, date_added) VALUES ('$userId', '$videoFile', '$description', NOW())");

            if ($query) {
                // Update num_posts for the logged-in user after successful upload
                $updateQuery = "UPDATE users SET num_posts = num_posts + 1 WHERE username = '$userId'";
                mysqli_query($con, $updateQuery);

                // Redirect to profile.php after successful upload
                header("Location: profile.php?upload=success");
                exit();
            } else {
                // Database error - redirect back
                header("Location: profile.php?error=db_error");
                exit();
            }
        } else {
            // Upload error - redirect back
            header("Location: profile.php?error=upload_error");
            exit();
        }
    }
} else {
    // No file or description - redirect back
    header("Location: profile.php?error=no_data");
    exit();
}
?>

</body>
</html>
