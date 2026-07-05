<?php
include "config/config.php";

if (isset($_POST['uploadStory'])) {
    $username = $_SESSION['username'];

    $result = mysqli_query($con, "SELECT username FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($result);
    $userId = $user['username'];

    $imageName = $_FILES['storyImage']['name'];
    $imageTmpName = $_FILES['storyImage']['tmp_name'];
    $videoName = $_FILES['storyVideo']['name'];
    $videoTmpName = $_FILES['storyVideo']['tmp_name'];

    $targetDir = "assests/images/stories/";
    $imagePath = $targetDir . uniqid() . basename($imageName);
    $videoPath = $targetDir . uniqid() . basename($videoName);

    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
    $videoFileType = strtolower(pathinfo($videoPath, PATHINFO_EXTENSION));

    if ($imageName && !in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    if ($videoName && $videoFileType != "mp4") {
        echo "Sorry, only MP4 video files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if ($imageName && move_uploaded_file($imageTmpName, $imagePath)) {
            $expiresAt = date("Y-m-d H:i:s", strtotime("+24 hours"));
            $query = mysqli_query($con, "INSERT INTO stories (username, image_url, expires_at) VALUES ('$userId', '$imagePath', '$expiresAt')");
        } elseif ($videoName && move_uploaded_file($videoTmpName, $videoPath)) {
            $expiresAt = date("Y-m-d H:i:s", strtotime("+24 hours"));
            $query = mysqli_query($con, "INSERT INTO stories (username, video_url, expires_at) VALUES ('$userId', '$videoPath', '$expiresAt')");
        }

        if ($query) {
            header("Location: index.php");
        } else {
            echo "Error uploading story.";
        }
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}
?>
