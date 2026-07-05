<html>
<body>
    <head>
        <style type="text/css">
            .post-card {
    max-width: 600px;
    margin: 20px auto;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    background-color: #fff;
}

.post-card img {
    max-width: 100%;
    height: auto;
    display: block;
    border-bottom: 1px solid #ddd;
}

.post-card video {
    max-width: 100%;
    height: auto;
    display: block;
    border-bottom: 1px solid #ddd;
}

.post-card .card-body {
    padding: 15px;
}

.post-card .card-text {
    font-size: 16px;
    line-height: 1.5;
    color: #333;
}

.comment {
    border-bottom: 1px solid #f0f0f0;
    padding: 10px 0;
}

.comment:last-child {
    border-bottom: none;
}

.comment strong {
    font-size: 14px;
    color: #007bff;
}

.comment p {
    margin: 5px 0;
    font-size: 14px;
    color: #555;
}

textarea.form-control {
    resize: none;
}

.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    transition: background-color 0.3s ease, border-color 0.3s ease;
}

.btn-primary:hover {
    background-color: #0056b3;
    border-color: #004085;
}

        </style>
    </head>

<?php
include "includes/header.php";

if (isset($_SESSION['username'])) {
    $userLoggedIn = $_SESSION['username'];
    $user_details_query = mysqli_query($con, "SELECT * FROM users WHERE username='$userLoggedIn'");
    $user = mysqli_fetch_array($user_details_query);
    //header("Location:comment_from_profile.php");
} else {
    header("Location: register.php");
    exit;
}

// Check if a comment is being posted
if(isset($_POST['postComment'])) {
    $post_id = $_POST['post_id'];
    $post_body = strip_tags($_POST['comment_body']); // Remove HTML tags
    $post_body = mysqli_real_escape_string($con, $post_body);
    $date_time_now = date("Y-m-d H:i:s");

    // Insert comment into database
    $insert_comment = mysqli_query($con, "INSERT INTO comments (body, added_by, date_added, post_id) VALUES ('$post_body', '$userLoggedIn', '$date_time_now', '$post_id')");
    header("Location:profile.php");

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
}

// Fetch and display both posts and reels
if(isset($_POST['comment'])) {
    $id = $_POST['comment']; // Ensure this is secure or use GET instead
    $posts_query = mysqli_query($con, "SELECT * FROM posts WHERE id='$id'");
    $reels_query = mysqli_query($con, "SELECT * FROM reels WHERE id='$id'");

    while ($row = mysqli_fetch_array($posts_query)) {
        $body = $row['body'];
        $date_added = $row['date_added'];
        $image_path = $row['image_path'];
        $post_id = $row['id'];
        ?>

        <div class="post-card">
            <?php if ($image_path) { ?>
            <img src="<?php echo $image_path; ?>" class="card-img-top" alt="Post Image">
            <?php } ?>
            <div class="card-body">
                <p class="card-text"><?php echo $body; ?></p>
                <small class="text-muted">Posted on: <?php echo $date_added; ?></small>

                <!-- Comment Form -->
                <form method="POST" action="">
                    <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
                    <div class="mb-3">
                        <textarea class="form-control" name="comment_body" rows="2" placeholder="Add a comment..." required></textarea>
                    </div>
                    <button type="submit" name="postComment" class="btn btn-primary">Submit Comment</button>
                </form>

                <!-- Display Comments -->
                <div class="mt-3">
                    <?php
                    $comments_query = mysqli_query($con, "SELECT * FROM comments WHERE post_id='$post_id' ORDER BY date_added DESC");
                    while ($comment = mysqli_fetch_array($comments_query)) {
                        $comment_body = $comment['body'];
                        $comment_by = $comment['added_by'];
                        $comment_date = $comment['date_added'];

                        // Fetch user details
                        $user_query = mysqli_query($con, "SELECT first_name, last_name FROM users WHERE username='$comment_by'");
                        $user = mysqli_fetch_array($user_query);
                        $comment_user_name = $user['first_name'] . " " . $user['last_name'];
                        ?>

                        <div class="comment mb-2">
                            <strong><?php echo $comment_user_name; ?></strong> <small class="text-muted"><?php echo $comment_date; ?></small>
                            <p><?php echo $comment_body; ?></p>
                        </div>

                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php
    }

    // Display reels if the post id matches a reel id
    while ($row = mysqli_fetch_array($reels_query)) {
        $description = $row['description'];
        $date_added = $row['date_added'];
        $video_path = $row['video_path'];
        $reel_id = $row['id'];
        ?>

        <div class="post-card">
            <?php if ($video_path) { ?>
            <video width="100%" height="auto" controls>
                <source src="<?php echo $video_path; ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <?php } ?>
            <div class="card-body">
                <p class="card-text"><?php echo $description; ?></p>
                <small class="text-muted">Posted on: <?php echo $date_added; ?></small>

                <!-- Comment Form -->
                <form method="POST" action="">
                    <input type="hidden" name="post_id" value="<?php echo $reel_id; ?>">
                    <div class="mb-3">
                        <textarea class="form-control" name="comment_body" rows="2" placeholder="Add a comment..." required></textarea>
                    </div>
                    <button type="submit" name="postComment" class="btn btn-primary">Submit Comment</button>
                </form>

                <!-- Display Comments -->
                <div class="mt-3">
                    <?php
                    $comments_query = mysqli_query($con, "SELECT * FROM comments WHERE post_id='$reel_id' ORDER BY date_added DESC");
                    while ($comment = mysqli_fetch_array($comments_query)) {
                        $comment_body = $comment['body'];
                        $comment_by = $comment['added_by'];
                        $comment_date = $comment['date_added'];

                        // Fetch user details
                        $user_query = mysqli_query($con, "SELECT first_name, last_name FROM users WHERE username='$comment_by'");
                        $user = mysqli_fetch_array($user_query);
                        $comment_user_name = $user['first_name'] . " " . $user['last_name'];
                        ?>

                        <div class="comment mb-2">
                            <strong><?php echo $comment_user_name; ?></strong> <small class="text-muted"><?php echo $comment_date; ?></small>
                            <p><?php echo $comment_body; ?></p>
                        </div>

                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php
    }
}
?>

</body>
</html>
