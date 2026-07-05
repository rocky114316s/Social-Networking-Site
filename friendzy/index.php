<?php include("includes/header.php"); ?><br>
<?php include("includes/device_check.html"); ?>
    <br>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="sortcut icon" type="image/icon" href="assests/images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
    .reels-container {
        margin-top: 20px;
    }

    .reel {
        background-color: #fff;
        padding: 15px;
        margin-bottom: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }

    .reel-header {
        display: flex;
        align-items: center;
    }

    .reel-profile-pic {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-right: 10px;
    }

    .reel-username {
        font-weight: bold;
    }

    .reel-video {
        width: 100%;
        margin-top: 10px;
    }

    .reel-description {
        margin-top: 10px;
        color: #555;
    }
    .col-sm-6 {
        width: 50%;
    }

    .main_column {
        background-color: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }

    .stories-container {
        display: flex;
        overflow-x: auto;
        padding: 10px 0;
    }

    .story,
    .add-story {
        flex: 0 0 auto;
        width: 80px;
        margin-right: 25px;
        /* Increased margin to create more space between stories */
        text-align: center;
        position: relative;
        cursor: pointer;
    }

    .story img,
    .add-story img {
        width: 100%;
        height: 80px;
        border-radius: 50%;
        border: 2px solid #ff5a5f;
        object-fit: cover;
    }

    .username {
        margin-top: 5px;
        font-size: 14px;
        color: #333;
    }

    .add-story-icon {
        width: 100%;
        height: 80px;
        border-radius: 50%;
        border: 2px solid #ff5a5f;
        background-color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #ff5a5f;
        cursor: pointer;
    }

    .user_details img {
        border-radius: 50%;
        width: 50px;
        height: 50px;
    }

    .wh-sp {
        height: 20px;
    }

    .count_table {
        width: 100%;
        text-align: center;
    }

    .count_table th,
    .count_table td {
        padding: 10px;
    }

    .about-style-tab td {
        padding: 5px;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html,
    body {
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .content {
        flex: 1;
    }

    .footer-style {
        list-style: none;
        display: flex;
        justify-content: center;
        padding: 10px 0;
        background-color: #f1f1f1;
    }

    .footer-style li {
        margin: 0 10px;
    }

    .footer-style a {
        text-decoration: none;
        color: #000;
    }

    .footer {
        background-color: #f1f1f1;
        text-align: center;
    }

    .like-icon {
        font-size: 24px;
        color: #ff5a5f;
        cursor: pointer;
    }

    /* Loader Styles */
    /* Loader Styles */
    .loader-wrapper {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.8);
        /* Semi-transparent background */
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        /* Ensure loader is on top of other content */
    }

    .loader-image {
        width: 100px;
        /* Adjust the size of your loader image */
        height: 100px;
        /* Adjust the size of your loader image */
    }
    </style>
</head>

<body>
    <?php
  if (isset($_POST['upload_story'])) {
    $story_image = $_FILES['story_image']['name'];
    $story_image_tmp = $_FILES['story_image']['tmp_name'];
    $story_image_path = "assets/images/stories/" . $story_image;
    move_uploaded_file($story_image_tmp, $story_image_path);

    $uploadQuery = mysqli_query($con, "INSERT INTO stories (username, image_url, expires_at) VALUES ('$userLoggedIn', '$story_image_path', DATE_ADD(NOW(), INTERVAL 24 HOUR))");

    if (!$uploadQuery) {
      echo "Error: " . mysqli_error($con);
    } else {
      header("Location: index.php");
      exit();
    }
  }
  ?>
    <!-- Loader HTML -->
    <!-- Loader HTML -->
    <div id="loader" class="loader-wrapper">
        <img src="assests/images/misc/spinner.gif" alt="Loading..." class="loader-image">
    </div>


    <div class="container">
        <div class="row">
            <div class="col-sm">
                <div class="user_details column">
                    <div class="profile-pic-container">
                        <img src="<?php echo htmlspecialchars($user['profile_pic']); ?>" class="main_profile_pic" class="img-fluid rounded-circle mb-3" style="width: 150px;height: 150px; object-fit: cover";>
                    </div>

                    <h4 class="card-title" style="font-weight: bold; margin-bottom: 8px;">
                        <a style="color: #444; text-decoration: none;"
                            href="<?php echo htmlspecialchars($userLoggedIn); ?>"><?php echo htmlspecialchars($user['first_name']); ?>
                            <?php echo htmlspecialchars($user['last_name']); ?></a>
                    </h4>
                    <h5 class="card-subtitle mb-2 text-muted">@<?php echo htmlspecialchars($user['username']); ?></h5>

                    <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($user['bio']); ?></h6>
                    <div class="wh-sp"></div>
                    <table class="count_table">
                        <thead>
                            <tr>
                                <th style="border-right: 1px solid #000;">Posts</th>
                                <th>Likes</th>
                            </tr>
                        </thead>
                        <tr>
                            <td style="border-right: 1px solid #000;">
                                <?php echo htmlspecialchars($user['num_posts']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($user['num_likes']); ?></td>
                        </tr>
                    </table>

                </div>
                <center>
                <section style="width: 500px;">
                    
                        <img 
    src="assests/images/logo.png" 
    alt="Friendzy Logo" 
    style="max-width: 300px; height: 50%; filter: drop-shadow(1px 1px 2px black);" 
/>

                    </a>

                </section>
                 </center>
            </div>

            <div class="col-sm-6">
                <div class="main_column column">
                    <div class="stories-container">
                        <div class="stories-container">
                            <?php
              $followQuery = mysqli_query($con, "SELECT friend_array FROM users WHERE username='$userLoggedIn'");
              if (!$followQuery) {
                echo "Error: " . mysqli_error($con);
              } else {
                $followedUsers = [];
                $row = mysqli_fetch_array($followQuery);
                $friendArray = explode(',', $row['friend_array']);
                $followedUsers = array_merge($friendArray, [$userLoggedIn]);

                if (count($followedUsers) > 0) {
                  $followedUsersStr = "'" . implode("','", $followedUsers) . "'";

                  $storyQuery = mysqli_query($con, "SELECT * FROM stories WHERE username IN ($followedUsersStr) AND expires_at > NOW()");

                  if (!$storyQuery) {
                    echo "Error: " . mysqli_error($con);
                  } else {
                    $userStoryQuery = mysqli_query($con, "SELECT * FROM stories WHERE username='$userLoggedIn' AND expires_at > NOW()");
                    $userHasStory = mysqli_num_rows($userStoryQuery) > 0;

                    if (!$userHasStory) {
                      echo "
              <div class='add-story'>
                <div class='add-story-icon' data-bs-toggle='modal' data-bs-target='#uploadStoryModal'><i class='fas fa-plus'></i></div>
                <div class='username'>Your Story</div>
              </div>
            ";}
                    while ($row = mysqli_fetch_array($storyQuery)) {
                      $image_url = htmlspecialchars($row['image_url']);
                      $video_url = htmlspecialchars($row['video_url']);
                      $username = htmlspecialchars($row['username']);

                      $userQuery = mysqli_query($con, "SELECT profile_pic FROM users WHERE username='$username'");
                      $userRow = mysqli_fetch_array($userQuery);
                      $profile_pic = htmlspecialchars($userRow['profile_pic']);

                      echo "
              <div class='story' onclick='showStory(\"$image_url\", \"$video_url\")'>
                <img src='$profile_pic' alt='Profile Picture'>
                <div class='username' >$username</div>
              </div>
            ";
                    }
                  }
                } else {
                  echo "
          <div class='add-story'>
            <div class='add-story-icon' data-bs-toggle='modal' data-bs-target='#uploadStoryModal'><i class='fas fa-plus'></i></div>
            <div class='username'>Your Story</div>
          </div>
        ";
                }
              }
              ?>
                        </div><br>

                    </div>

                    <div class="wh-sp"></div>
                    <div class="posts_area"></div>
                    

                </div>
            </div>

            <div class="wh-sp"></div>

            <div class="wh-sp"></div>

            <!-- Story Modal -->
            <div class="modal fade" id="storyModal" tabindex="-1" aria-labelledby="storyModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="storyModalLabel">Story</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <img id="storyImage" src="" class="img-fluid" alt="Story"
                                style="display:none; height: 600px; width: 100%;">
                            <video id="storyVideo" class="img-fluid" controls
                                style="display:none; height: 600px; width: 100%;">
                                <source id="storyVideoSource" src="" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Modal for story upload -->
            <div id="uploadStoryModal" class="modal" tabindex="-1" aria-labelledby="uploadStoryModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="uploadStoryModalLabel">Upload Story</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Form for uploading a story -->
                            <form action="upload_story.php" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="storyImage" class="form-label">Select Image</label>
                                    <input type="file" class="form-control" id="storyImage" name="storyImage"
                                        accept="image/*">
                                </div>
                                <div class="mb-3">
                                    <label for="storyVideo" class="form-label">Select Video</label>
                                    <input type="file" class="form-control" id="storyVideo" name="storyVideo"
                                        accept="video/*">
                                </div>
                                <button type="submit" name="uploadStory" class="btn btn-primary">Upload</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


        <!-- Modal for displaying the story -->
            <div id="storyModal" class="modal fade" tabindex="-1" aria-labelledby="storyModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="storyModalLabel">Story</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <img id="storyImage" src="" alt="Story" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div><br>



            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
                crossorigin="anonymous"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
            var userLoggedIn = '<?php echo htmlspecialchars($userLoggedIn); ?>';

            function showStory(imageUrl, videoUrl) {
                if (imageUrl) {
                    $('#storyImage').attr('src', imageUrl);
                    $('#storyImage').show();
                    $('#storyVideo').hide();
                } else if (videoUrl) {
                    $('#storyVideo').attr('src', videoUrl);
                    $('#storyVideo').show();
                    $('#storyImage').hide();
                }
                var myModal = new bootstrap.Modal(document.getElementById('storyModal'));
                myModal.show();
            }


            $(document).ready(function() {
                $('#loading').show();

                // Original ajax request for loading first posts 
                $.ajax({
                    url: "includes/handlers/ajax_load_posts.php",
                    type: "POST",
                    data: "page=1&userLoggedIn=" + userLoggedIn,
                    cache: false,
                    success: function(data) {
                        $('#loading').hide();
                        $('.posts_area').html(data);
                    }
                });

                $(window).scroll(function() {
                    var height = $(".posts_area").height(); // Div containing posts
                    var scroll_top = $(this).scrollTop();
                    var page = $(".posts_area").find(".nextPage").val();
                    var noMorePosts = $(".posts_area").find(".noMorePosts").val();

                    if (($(window).scrollTop() + $(window).height() >= $(document).height()) &&
                        noMorePosts == 'false') {
                        $('#loading').show();
                        $.ajax({
                            url: "includes/handlers/ajax_load_posts.php",
                            type: "POST",
                            data: "page=" + page + "&userLoggedIn=" + userLoggedIn,
                            cache: false,
                            success: function(response) {
                                $('.posts_area').find('.nextPage')
                                    .remove(); // Removes current .nextpage 
                                $('.posts_area').find('.noMorePosts')
                                    .remove(); // Removes current .nextpage 
                                $('#loading').hide();
                                $('.posts_area').append(response);
                            }
                        });
                    }
                    return false;
                });
            });
            </script>
            <script>
            $(document).ready(function() {
                // Show loader on page load
                $('#loader').show();

                // Original ajax request for loading first posts 
                $.ajax({
                    url: "includes/handlers/ajax_load_posts.php",
                    type: "POST",
                    data: "page=1&userLoggedIn=" + userLoggedIn,
                    cache: false,
                    success: function(data) {
                        $('#loader').hide(); // Hide loader when data is loaded
                        $('.posts_area').html(data);
                    }
                });

                $(window).scroll(function() {
                    var height = $(".posts_area").height(); // Div containing posts
                    var scroll_top = $(this).scrollTop();
                    var page = $(".posts_area").find(".nextPage").val();
                    var noMorePosts = $(".posts_area").find(".noMorePosts").val();

                    if (($(window).scrollTop() + $(window).height() >= $(document).height()) &&
                        noMorePosts == 'false') {
                        $('#loader').show(); // Show loader when starting to load more posts
                        $.ajax({
                            url: "includes/handlers/ajax_load_posts.php",
                            type: "POST",
                            data: "page=" + page + "&userLoggedIn=" + userLoggedIn,
                            cache: false,
                            success: function(response) {
                                $('.posts_area').find('.nextPage')
                                    .remove(); // Removes current .nextpage 
                                $('.posts_area').find('.noMorePosts')
                                    .remove(); // Removes current .nextpage 
                                $('#loader').hide(); // Hide loader when data is loaded
                                $('.posts_area').append(response);
                            }
                        });
                    }
                    return false;
                });
            });
            </script>
            <div class="footer">
                <ul class="footer-style">
                    <li>Friendzy &copy; 2024</li>&bull;
                    <li><a href="about_friendzy/about.php">About</a></li> &middot;
                    <li><a href="about_friendzy/help.php">Help</a></li> &middot;
                    <li><a href="about_friendzy/term.php">Terms</a></li> &middot;
                    <li><a href="about_friendzy/privacy.php">Privacy</a></li> &middot;
                    <li><a href="#">Info</a></li> &middot;
                    <li><a href="about_friendzy/feedback.php">Feedback</a></li>
                    <li><a href="about_friendzy/feedback_display.php">Check User's Feedback</a></li>
                </ul>
            </div>
</body>

</html>