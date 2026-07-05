<?php  
require 'config/config.php';
include("includes/classes/User.php");
include("includes/classes/Post.php");
include("includes/classes/Notification.php");

if (isset($_SESSION['username'])) {
    $userLoggedIn = $_SESSION['username'];
    $user_details_query = mysqli_query($con, "SELECT * FROM users WHERE username='$userLoggedIn'");
    $user = mysqli_fetch_array($user_details_query);
} else {
    header("Location: register.php");
}
?>
<html>
<head>
    <title>Comments</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="assets/css/comments.css">
</head>
<body>
    <script>
        function toggle() {
            var element = document.getElementById("comment_section");
            element.style.display = (element.style.display == "block") ? "none" : "block";
        }
    </script>

    <?php  
    if(isset($_GET['post_id'])) {
        $post_id = $_GET['post_id'];
    }

    if(isset($_POST['postComment' . $post_id])) {
        $post_body = strip_tags($_POST['post_body']); // Remove HTML tags
        $post_body = mysqli_real_escape_string($con, $post_body);
        $date_time_now = date("Y-m-d H:i:s");
        $insert_post = mysqli_query($con, "INSERT INTO comments (body, added_by, user_to, date_added, deleted, post_id) VALUES ('$post_body', '$userLoggedIn', '$posted_to', '$date_time_now', 'no', '$post_id')");

        // Handle notifications
        $posted_to = $row['added_by'];
        if($posted_to != $userLoggedIn) {
            $notification = new Notification($con, $userLoggedIn);
            $notification->insertNotification($post_id, $posted_to, "comment");
        }
        if ($user_to != 'none' && $user_to != $userLoggedIn) {
            $notification = new Notification($con, $userLoggedIn);
            $notification->insertNotification($post_id, $user_to, "profile_comment");
        }

        // Notify users who have already commented
        $get_commenters = mysqli_query($con, "SELECT DISTINCT added_by FROM comments WHERE post_id='$post_id'");
        $notified_users = array();
        while ($row = mysqli_fetch_array($get_commenters)) {
            if($row['added_by'] != $posted_to && $row['added_by'] != $user_to && $row['added_by'] != $userLoggedIn && !in_array($row['added_by'], $notified_users)) {
                $notification = new Notification($con, $userLoggedIn);
                $notification->insertNotification($post_id, $row['added_by'], "comment_non_owner");
                $notified_users[] = $row['added_by'];
            }
        }

        echo "<p>Comment Posted!</p>";
    }
    ?>

    <form action="comment_frame_from_profile.php?post_id=<?php echo $post_id; ?>" id="comment_form" name="postComment<?php echo $post_id; ?>" method="POST">
        <textarea placeholder="Comment Something..." name="post_body"></textarea>
        <input type="submit" name="postComment<?php echo $post_id; ?>" value="Post!">
    </form>

    <!-- Load comments -->
    <?php
    $get_comments = mysqli_query($con, "SELECT * FROM comments WHERE post_id='$post_id' ORDER BY id DESC");
    $count = mysqli_num_rows($get_comments);

    if($count != 0) {
        while($comment = mysqli_fetch_array($get_comments)) {
            $comment_body = $comment['body'];
            $posted_by = $comment['added_by'];
            $date_added = $comment['date_added'];

            // Timeframe
            $date_time_now = date("Y-m-d H:i:s");
            $start_date = new DateTime($date_added);
            $end_date = new DateTime($date_time_now);
            $interval = $start_date->diff($end_date);

            if($interval->y >= 1) {
                $time_message = $interval->y . " year" . ($interval->y > 1 ? "s" : "") . " ago";
            } elseif($interval->m >= 1) {
                $days = $interval->d == 0 ? " ago" : ($interval->d == 1 ? " day ago" : $interval->d . " days ago");
                $time_message = $interval->m . " month" . ($interval->m > 1 ? "s" : "") . $days;
            } elseif($interval->d >= 1) {
                $time_message = $interval->d == 1 ? "Yesterday" : $interval->d . " days ago";
            } elseif($interval->h >= 1) {
                $time_message = $interval->h . " hour" . ($interval->h > 1 ? "s" : "") . " ago";
            } elseif($interval->i >= 1) {
                $time_message = $interval->i . " minute" . ($interval->i > 1 ? "s" : "") . " ago";
            } else {
                $time_message = $interval->s < 30 ? "Just now" : $interval->s . " seconds ago";
            }

            $user_obj = new User($con, $posted_by);
    ?>
    
    <div class="comment_section">
        <div class="main_column column">
            <div class="media">
                <a href="<?php echo $posted_by ?>" target="_parent"><img src="<?php echo $user_obj->getProfilePic() ?>" height=40 width=40 class='mr-3 profile_pic_post'></a>
                <div class='media-body'>
                    <h5 class='card-title post_name'><a href='<?php echo $posted_by ?>' target="_parent"><?php echo $user_obj->getFirstAndLastName() ?></a> &middot; <?php echo $time_message ?></h5>
                    <div id='post_body'><?php echo $comment_body; ?></div>
                </div>
            </div>
        </div>
    </div>

    <?php
        } // End while
    } else {
    ?>

    <div class="comment_section">
        <div class="main_column column">
            <div class="media">
                <div class='media-body'>
                    <div id='post_body'>Be the first one to post a comment!</div>
                </div>
            </div>
        </div>
    </div>

    <?php
    }
    ?>
</body>
</html>
