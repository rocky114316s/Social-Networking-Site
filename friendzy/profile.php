<?php
include("includes/header.php");
$isOwnProfile = false;

// Check if the profile username is provided
if (isset($_GET['profile_username'])) {
    $username = $_GET['profile_username'];
    $user_details_query = mysqli_query($con, "SELECT * FROM users WHERE username='$username'");
    $user_array = mysqli_fetch_array($user_details_query);

    // Check if the profile being viewed is the logged-in user's profile
    $isOwnProfile = ($userLoggedIn == $username);
} else {
    // Redirect to some page or show an error if profile_username is not set
    header("Location: index.php");
    exit;
}
$num_friends = (substr_count($user_array['friend_array'], ",")) - 1;

if (isset($_POST['remove_friend'])) {
    $user = new User($con, $userLoggedIn);
    $user->removeFriend($username);
}

if (isset($_POST['add_friend'])) {
    $user = new User($con, $userLoggedIn);
    $user->sendRequest($username); 
}

if (isset($_POST['respond_request'])) {
    header("Location: requests.php");
    exit;
}

if (isset($_POST['post_button'])) {
    $post = new Post($con, $userLoggedIn);
    $post->submitPost($_POST['post_body'], $_POST['user_to']);
    header("Location: profile.php?profile_username=$username");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    
<link rel="sortcut icon" type="image/icon" href="assests/images/logo.png">
    
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
      img:hover {
    filter: drop-shadow(1px 1px 20px blue);
    transition: filter 0.3s ease-in-out;
}
/* General button styles */
.btn {
    border-radius: 25px !important;
    font-size: 16px;
    padding: 10px 20px;
    transition: all 0.3s ease-in-out;
    width: 200px;
}

.btn-primary {
    background: linear-gradient(to right, #007bff, #0056b3);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(to right, #0056b3, #007bff);
    transform: scale(1.05);
    color: #fff;
}

.btn-success {
    background: linear-gradient(to right, #28a745, #1d7f34);
    border: none;
}

.btn-success:hover {
    background: linear-gradient(to right, #1d7f34, #28a745);
    transform: scale(1.05);
    color: #fff;
}

.btn-danger {
    background: linear-gradient(to right, #dc3545, #b32434);
    border: none;
}

.btn-danger:hover {
    background: linear-gradient(to right, #b32434, #dc3545);
    transform: scale(1.05);
    color: #fff;
}

.btn-warning {
    background: linear-gradient(to right, #ffc107, #e0a800);
    border: none;
}

.btn-warning:hover {
    background: linear-gradient(to right, #e0a800, #ffc107);
    transform: scale(1.05);
    color: #fff;
}

.btn-secondary {
    background: linear-gradient(to right, #6c757d, #565e64);
    border: none;
}

.btn-secondary:hover {
    background: linear-gradient(to right, #565e64, #6c757d);
    transform: scale(1.05);
    color: #fff;
}

/* Profile image hover effect */
.img-fluid {
    transition: all 0.3s ease-in-out;
}

.img-fluid:hover {
    transform: scale(1.1);
    filter: brightness(1.2);
}

/* Card styles */
.card {
    border: none;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
}

/* Post card specific styles */
.post-card img {
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
}

/* Text alignment for posts and reels */
.card-text {
    text-align: justify;
}

/* Like, Share, Comment buttons */
.text-primary, .text-secondary, .text-success, .text-danger {
    transition: all 0.3s ease-in-out;
}

.text-primary:hover, .text-secondary:hover, .text-success:hover, .text-danger:hover {
    transform: scale(1.2);
    text-decoration: underline;
}

/* Reels and post section spacing */
.container .row {
    margin-bottom: 20px;
}





  </style>

  <?php if (isset($_GET['upload'])) : ?>
    <script>
        window.onload = function() {
            var myModal = new bootstrap.Modal(document.getElementById('uploadReelModal'));
            myModal.show();
        }
    </script>
    <?php endif; ?>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body text-center">
                    <img src="<?php echo $user_array['profile_pic']; ?>" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    <h3 class="card-title"><?php echo $user_array['first_name']; ?> <?php echo $user_array['last_name']; ?></h3>
                    <h4 class="card-subtitle mb-2 text-muted">@<?php echo $user_array['username']; ?></h4>
                    <h5 class="card-subtitle mb-2 text-muted"><?php echo $user_array['bio']; ?></h5>

                    <div class="d-flex justify-content-center mt-3">
                        <div class="mx-3 text-center">
                            <h6 class="font-weight-bold mb-0"><?php echo $user_array['num_posts']; ?></h6>
                            <small class="text-muted">posts</small>
                        </div>
                        <div class="mx-3 text-center">
                            <h6 class="font-weight-bold mb-0"><?php echo $num_friends; ?></h6>
                            <small class="text-muted">followers</small>
                        </div>
                        <div class="mx-3 text-center">
                            <h6 class="font-weight-bold mb-0"><?php echo $user_array['num_followings']; ?></h6>
                            <small class="text-muted">followings</small>
                        </div>
                    </div>

                    <?php if($userLoggedIn != $username) { ?>
                    <div class="mt-3">
                        <p class="mb-0">
                            <?php 
                            $logged_in_user_obj = new User($con, $userLoggedIn);
                            echo '<label class="font-weight-bold">Mutual Connections: &thinsp;' . $logged_in_user_obj->getMutualFriends($username) . '</label>';
                            ?>
                        </p>
                        <form action="<?php echo $username; ?>" method="POST" class="mt-2">
                            <?php
                            $profile_user_obj = new User($con, $username);
                            if($profile_user_obj->isClosed()) {
                                header("Location: user_closed.php");
                                exit;
                            }

                            if($logged_in_user_obj->isFriend($username)) {
                                echo '<input type="submit" name="remove_friend" class="btn btn-danger btn-block" value="Remove Friend">';
                            } else if($logged_in_user_obj->didRecieveRequest($username)) {
                                echo '<input type="submit" name="respond_request" class="btn btn-warning btn-block" value="Respond to Request">';
                            } else if($logged_in_user_obj->didSendRequest($username)) {
                                echo '<input type="submit" name="respond_request" class="btn btn-secondary btn-block" value="Request Sent">';
                            } else {
                                echo '<input type="submit" name="add_friend" class="btn btn-success btn-block" value="Add Friend">';
                            }
                            ?>
                        </form>
                    </div>
                    <?php } ?>

                    <?php if ($isOwnProfile) { ?>
                    <div class="text-center mt-3">
                       <a href="create_post.php"> <button type="button" class="btn btn-primary" name="post">Post Something!</button></a>
                    </div>
                    <div class="text-center mt-3">
         <a href="create_reel.php"><button type="button" class="btn btn-primary" name="sprint" >Create Sprints</button></a>
    </div>
                    <?php } ?>

                    <?php if(($username != $userLoggedIn) && ($logged_in_user_obj->isFriend($username))) { ?>
                    <div class="text-center mt-3">
                        <a class="btn btn-secondary" href="messages.php?u=<?php echo $username; ?>">Send a message!</a>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Posts section -->
<div class="container mt-5">
    <div class="row">
        <?php
        $posts_query = mysqli_query($con, "SELECT * FROM posts WHERE added_by='$username' ORDER BY date_added DESC");
        while ($row = mysqli_fetch_array($posts_query)) {
            $body = $row['body'];
            $date_added = $row['date_added'];
            $image_path = $row['image_path'];
            $id = $row['id'];
        ?>
            <div class="col-md-4 mb-4">
                <div class="card post-card">
                    <a href="show_post.php?id=<?php echo $id; ?>"><?php if($image_path) { ?>
                    <img src="<?php echo $image_path; ?>" class="card-img-top" alt="Post Image">
                    <?php } ?></a>
                    <div class="card-body">
                        <p class="card-text"><?php echo $body; ?></p>
                        <small class="text-muted">Posted on: <?php echo $date_added; ?></small>
                        <div class="d-flex justify-content-between mt-3">
                            <a href="#" class="text-decoration-none text-primary">
                                <i class="bi bi-hand-thumbs-up"></i> Like
                            </a>
                            <a href="#" class="text-decoration-none text-secondary">
                                <i class="bi bi-share"></i> Share
                            </a>

                            <!-- for comment-->
                           <form id="commentForm<?php echo $id; ?>" method="POST" action="comment_from_profile.php">
    <input type="hidden" name="comment" value="<?php echo $id; ?>">
</form>

<a href="javascript:void(0);" class="text-decoration-none text-success" data-bs-toggle="collapse" data-bs-target="#commentSection<?php echo $id; ?>" aria-expanded="false" aria-controls="commentSection<?php echo $id; ?>" onclick="submitCommentForm(<?php echo $id; ?>);">
    <i class="bi bi-chat-dots"></i> Comment
</a>

<script>
    function submitCommentForm(id) {
        document.getElementById('commentForm' + id).submit();
    }
</script>


<?php if ($userLoggedIn == $username) { ?>
    <form id="DelForm<?php echo $id; ?>" method="POST" action="delete_post.php">
        <input type="hidden" name="delete_id" value="<?php echo $id; ?>">
    </form>

    <a href="javascript:void(0);" class="text-decoration-none text-danger"
       onclick="submitDelForm(<?php echo $id; ?>);">
        <i class="bi bi-trash"></i> Delete
    </a>

    <script>
        function submitDelForm(id) {
            if (confirm("Are you sure you want to delete this post?")) {
                document.getElementById('DelForm' + id).submit();
            }
        }
    </script>
<?php } ?>

                        </div>

                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>

<!-- Reels section -->
<div class="container mt-5">
    <div class="row">
        <?php
        $reels_query = mysqli_query($con, "SELECT * FROM reels WHERE added_by='$username' ORDER BY date_added DESC");
        while ($row = mysqli_fetch_array($reels_query)) {
            //$title = $row['title'];
            $description = $row['description'];
            $video_path = $row['video_path'];
            $date_added = $row['date_added'];
            $id = $row['id'];
        ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <?php if (strpos($video_path, '.mp4') !== false) { ?>
                        <video controls class="card-img-top">
                            <source src="<?php echo $video_path; ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    <?php } else { ?>
                        <img src="<?php echo $video_path; ?>" class="card-img-top" alt="Reel Image">
                    <?php } ?>
                    <div class="card-body">
                        
                        <p class="card-text"><?php echo $description; ?></p>
                        <small class="text-muted">Posted on: <?php echo $date_added; ?></small>
                        <div class="d-flex justify-content-between mt-3">
                            <a href="#" class="text-decoration-none text-primary">
                                <i class="bi bi-hand-thumbs-up"></i> Like
                            </a>
                            <a href="#" class="text-decoration-none text-secondary">
                                <i class="bi bi-share"></i> Share
                            </a>
                            <!-- for comment-->
                            <form id="commentForm<?php echo $id; ?>" method="POST" action="comment_from_profile.php">
                                <input type="hidden" name="comment" value="<?php echo $id; ?>">
                            </form>

                            <a href="javascript:void(0);" class="text-decoration-none text-success" data-bs-toggle="collapse" data-bs-target="#commentSection<?php echo $id; ?>" aria-expanded="false" aria-controls="commentSection<?php echo $id; ?>" onclick="submitCommentForm(<?php echo $id; ?>);">
                                <i class="bi bi-chat-dots"></i> Comment
                            </a>

                            <script>
                                function submitCommentForm(id) {
                                    document.getElementById('commentForm' + id).submit();
                                }
                            </script>

                            <!-- for delete-->
                            <?php if($userLoggedIn == $username) { ?>
                            <form id="DelForm<?php echo $id; ?>" method="POST" action="delete_reel.php">
                                <input type="hidden" name="delete" value="<?php echo $id; ?>">
                            </form>

                            <a href="javascript:void(0);" class="text-decoration-none text-danger" data-bs-toggle="collapse" data-bs-target="#commentSection<?php echo $id; ?>" aria-expanded="false" aria-controls="commentSection<?php echo $id; ?>" onclick="submitDelForm(<?php echo $id; ?>);">
                                <i class="bi bi-trash"></i> Delete
                            </a>

                            <script>
                                function submitDelForm(id) {
                                    document.getElementById('DelForm' + id).submit();
                                }
                            </script>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>

  


<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

</body>
</html>
