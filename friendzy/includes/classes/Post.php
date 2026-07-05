<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
          /* Container for posts */
.main_column {
    margin-bottom: 20px;
    padding: 15px;
    background-color: #f9f9f9; /* Softer background for better contrast */
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Profile picture styling */
.profile_pic_post {
    border-radius: 50%;
    width: 50px;
    height: 50px;
    object-fit: cover;
    border: 2px solid #ddd; /* Add subtle border for a cleaner look */
}

/* Post name and time styling */
.post_name {
    margin-bottom: 2px;
    font-size: 14px;
    font-weight: bold;
    color: #333;
}

.post_time {
    font-size: 12px;
    color: #888;
}

/* Post body text */
.post_body {
    margin-top: 10px;
    font-size: 14px;
    color: #555;
}

/* Image inside posts */
.img-fluid {
    max-width: 100%;
    height: auto;
    margin-top: 10px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

/* Post options (Comments, Like Button) */
.newsFeedPostOptions {
    display: flex;
    justify-content: center; /* Center content horizontally */
    align-items: center;    /* Align content vertically */
    gap: 15px;              /* Space between elements */
    margin-top: 10px;
    font-size: 15px;
    color: #444;
    
}

/* Iframe styling for Like button */
.newsFeedPostOptions iframe {
    border: none;
    height: 25px; /* Adjust height to align better */
    vertical-align: middle; /* Align iframe with text */
   
}

/* Delete button styling */
.delete_button {
    border: none;
    background: none;
    font-size: 20px;
    color: #999;
    cursor: pointer;
    transition: color 0.2s ease;
}

.delete_button:hover {
    
}

/* Media layout for post header */
.media {
    display: flex;
    align-items: flex-start;
    gap: 15px; /* Space between profile picture and content */
}

.media-body {
    flex: 1; /* Allow the body to take up the remaining space */
}

/* Comments section */
.post_comment iframe {
    width: 100%;
    border: none;
    margin-top: 10px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

/* General link and heading styles */
a, h5 {
    text-decoration: none;
    color: #444;
    font-weight: bold;
    transition: color 0.2s ease;
}

a:hover {
    color: #007bff; /* Add subtle hover effect for links */
}

/* Cursor pointer for clickable posts */
.cursorp {
    cursor: pointer;
}

/* Button to load more posts */
.nextPage {
    display: block;
    margin: 20px auto;
    padding: 10px 20px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.nextPage:hover {
    background-color: #0056b3;
}

/* Centered message for no more posts */
.noMorePosts {
    text-align: center;
    color: #999;
    font-size: 14px;
    margin-top: 20px;
} 
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

</head>
<body>
<?php
class Post {
    private $user_obj;
    private $con;

    public function __construct($con, $user){
        $this->con = $con;
        $this->user_obj = new User($con, $user);
    }

    public function submitPost($body, $user_to, $imagePath) {
        $body = strip_tags($body); //removes html tags 
        $body = mysqli_real_escape_string($this->con, $body);
        $body = str_replace(array("\r\n", "\r", "\n"), "<br />", $body);
        $check_empty = preg_replace('/\s+/', '', $body); //Deletes all spaces 

        if($check_empty != "" || $imagePath != "") {

            $body_array = preg_split("/\s+/", $body);
            foreach ($body_array as $key => $value) {
                if(strpos($value, "www.youtube.com/watch?v=") !== false) {

                    $link = preg_split("/&/", $value);
                    $value = preg_replace("/watch\?v=/", "embed/", $link[0]);
                    $value = "<br><iframe width='420' height='315' src='".$value."'></iframe><br>";
                    $body_array[$key] = $value;
                }
            }

            $body = implode(" ", $body_array);

            //Current date and time
            $date_added = date("Y-m-d H:i:s");
            //Get username
            $added_by = $this->user_obj->getUsername();

            //If user is on own profile, user_to is 'none'
            if($user_to == $added_by) {
                $user_to = "none";
            }

            //Insert post into database
            $query = mysqli_query($this->con, "INSERT INTO posts (body, added_by, user_to, date_added, image_path) VALUES('$body', '$added_by', '$user_to', '$date_added', '$imagePath')");
            $returned_id = mysqli_insert_id($this->con);

            //Insert notification
            if($user_to != 'none') {
                $notification = new Notification($this->con, $added_by);
                $notification->insertNotification($returned_id, $user_to, "profile_post");
            }

            //Update post count for user 
            $num_posts = $this->user_obj->getNumPosts();
            $num_posts++;
            $update_query = mysqli_query($this->con, "UPDATE users SET num_posts='$num_posts' WHERE username='$added_by'");
        }
    }

    public function loadPostsFriends($data, $limit) {
        $page = $data['page']; 
        $userLoggedIn = $this->user_obj->getUsername();

        if($page == 1) 
            $start = 0;
        else 
            $start = ($page - 1) * $limit;

        $str = ""; //String to return 
        $data_query = mysqli_query($this->con, "SELECT * FROM posts WHERE deleted='no' ORDER BY id DESC");

        if(mysqli_num_rows($data_query) > 0) {
            $num_iterations = 0; //Number of results checked (not necessarily posted)
            $count = 1;

            while($row = mysqli_fetch_array($data_query)) {
                $id = $row['id'];
                $body = $row['body'];
                $img = $row['image_path']; // Retrieve the image path
                $added_by = $row['added_by'];
                $date_time = $row['date_added'];

                //Prepare user_to string so it can be included even if not posted to a user
                if($row['user_to'] == "none") {
                    $user_to = "";
                } else {
                    $user_to_obj = new User($this->con, $row['user_to']);
                    $user_to_name = $user_to_obj->getFirstAndLastName();
                    $user_to = "to <a href='" . $row['user_to'] ."'>" . $user_to_name . "</a>";
                }

                //Check if user who posted has their account closed
                $added_by_obj = new User($this->con, $added_by);
                if($added_by_obj->isClosed()) {
                    continue;
                }

                $user_logged_obj = new User($this->con, $userLoggedIn);
                if($user_logged_obj->isFriend($added_by)) {
                    if($num_iterations++ < $start)
                        continue; 

                    //Once 10 posts have been loaded, break
                    if($count > $limit) {
                        break;
                    } else {
                        $count++;
                    }

                    if($userLoggedIn == $added_by){
    $delete_button = "<button class='delete_button' id='post$id' style='border: none; background: #fff; font-size: 24px; color: #999; margin: 2px;'> &times; </button>";
} else {
    $delete_button = "";
}


                    $user_details_query = mysqli_query($this->con, "SELECT  *FROM users WHERE username='$added_by'");
                    $user_row = mysqli_fetch_array($user_details_query);
                    $first_name = $user_row['first_name'];
                    $last_name = $user_row['last_name'];
                    $profile_pic = $user_row['profile_pic'];

                    // Output the post with the necessary HTML
                    ob_start();
                    ?>
                    <script>
                        function toggle<?php echo $id; ?>() {
                            var target = $(event.target);
                            if (!target.is("a")) {
                                var x = document.getElementById("toggleComment<?php echo $id; ?>");
                                if (x.style.display == "block")
                                    x.style.display = "none";
                                else
                                    x.style.display = "block";
                            }
                        }
                    </script>
                    <?php
                    $comments_check = mysqli_query($this->con, "SELECT * FROM comments where post_id='$id' ");
                    $comments_check_num = mysqli_num_rows($comments_check);

                    // Timeframe
                    $date_time_now = date("Y-m-d H:i:s");
                    $start_date = new DateTime($date_time); //Time of post
                    $end_date = new DateTime($date_time_now); //Current time
                    $interval = $start_date->diff($end_date); //Difference between dates 
                    if($interval->y >= 1) {
                        if($interval == 1)
                            $time_message = $interval->y . " year ago"; //1 year ago
                        else 
                            $time_message = $interval->y . " years ago"; //1+ year ago
                    } else if ($interval->m >= 1) {
                        if($interval->d == 0) {
                            $days = " ago";
                        } else if($interval->d == 1) {
                            $days = $interval->d . " day ago";
                        } else {
                            $days = $interval->d . " days ago";
                        }
                        if($interval->m == 1) {
                            $time_message = $interval->m . " month". $days;
                        } else {
                            $time_message = $interval->m . " months". $days;
                        }
                    } else if($interval->d >= 1) {
                        if($interval->d == 1) {
                            $time_message = "Yesterday";
                        } else {
                            $time_message = $interval->d . " days ago";
                        }
                    } else if($interval->h >= 1) {
                        if($interval->h == 1) {
                            $time_message = $interval->h . " hour ago";
                        } else {
                            $time_message = $interval->h . " hours ago";
                        }
                    } else if($interval->i >= 1) {
                        if($interval->i == 1) {
                            $time_message = $interval->i . " minute ago";
                        } else {
                            $time_message = $interval->i . " minutes ago";
                        }
                    } else {
                        if($interval->s < 30) {
                            $time_message = "Just now";
                        } else {
                            $time_message = $interval->s . " seconds ago";
                        }
                    }

                    $str .= "<div class='main_column column cursorp' onClick='javascript:toggle$id()'>
            <div class='media'>
                <a href='$added_by'><img src='$profile_pic' class='mr-3 profile_pic_post'></a>
                <div class='media-body'>
                    <div class='deleteB' style='float:right;'>
                        $delete_button
                    </div>
                    <h5 class='card-title post_name'><a href='$added_by'> $first_name $last_name </a></h5>
                    <h6 class='card-subtitle mb-2 text-muted post_time'>$time_message</h6>
                    <b><p class='card-text post_body' style='font-size:16px'>$body</p></b>";

if($img != "") {
    $str .= "<img src='$img' class='img-fluid'>";
}

$str .= "<div class='newsFeedPostOptions centered-text '>
            Comments($comments_check_num)&nbsp;&nbsp;&nbsp;
            <iframe src='like.php?post_id=$id' scrolling='no'></iframe>
         </div>
       </div>
     </div>
     <div class='post_comment' id='toggleComment$id' style='display:none;'>
        <iframe src='comment_frame.php?post_id=$id' id='comment_iframe' frameborder='0'></iframe>
     </div>
   </div>";

                }
            }

            if($count > $limit) {
                $str .= "<input type='hidden' class='nextPage' value='" . ($page + 1) . "'>
                        <input type='hidden' class='noMorePosts' value='false'>";
            } else {
                $str .= "<input type='hidden' class='noMorePosts' value='true'><p style='text-align:center;'> No more posts to show! </p>";
            }
        }

        echo $str;
    }


   public function getSinglePost($post_id) {
    $userLoggedIn = $this->user_obj->getUsername();
    $str = ""; // String to return
    $data_query = mysqli_query($this->con, "SELECT * FROM posts WHERE deleted='no' AND id='$post_id'");

    if (mysqli_num_rows($data_query) > 0) {
        $row = mysqli_fetch_array($data_query);
        $id = $row['id'];
        $body = $row['body'];
        $img = $row['image_path']; // Retrieve the image path
        $added_by = $row['added_by'];
        $date_time = $row['date_added'];

        // Prepare user_to string
        if ($row['user_to'] == "none") {
            $user_to = "";
        } else {
            $user_to_obj = new User($this->con, $row['user_to']);
            $user_to_name = $user_to_obj->getFirstAndLastName();
            $user_to = "to <a href='" . $row['user_to'] . "'>" . $user_to_name . "</a>";
        }

        // Check if user who posted has their account closed
        $added_by_obj = new User($this->con, $added_by);
        if ($added_by_obj->isClosed()) {
            return; // Exit if user is closed
        }

        $user_logged_obj = new User($this->con, $userLoggedIn);
        if ($user_logged_obj->isFriend($added_by)) {

            // Determine if delete button should be shown
            if ($userLoggedIn == $added_by)
                $delete_button = "<button class='delete_button' id='post$id' style='border: none; background: #fff; font-size: 24px; color: #999; margin: 2px;'> &times; </button>";
            else
                $delete_button = "";

            $user_details_query = mysqli_query($this->con, "SELECT * FROM users WHERE username='$added_by'");
            $user_row = mysqli_fetch_array($user_details_query);
            $first_name = $user_row['first_name'];
            $last_name = $user_row['last_name'];
            $profile_pic = $user_row['profile_pic'];

            // Timeframe
            $date_time_now = date("Y-m-d H:i:s");
            $start_date = new DateTime($date_time); // Time of post
            $end_date = new DateTime($date_time_now); // Current time
            $interval = $start_date->diff($end_date); // Difference between dates 

            if ($interval->y >= 1) {
                $time_message = ($interval->y == 1) ? "1 year ago" : $interval->y . " years ago";
            } else if ($interval->m >= 1) {
                $days = ($interval->d == 0) ? "" : (($interval->d == 1) ? "1 day ago" : $interval->d . " days ago");
                $time_message = ($interval->m == 1) ? "1 month" . $days : $interval->m . " months" . $days;
            } else if ($interval->d >= 1) {
                $time_message = ($interval->d == 1) ? "Yesterday" : $interval->d . " days ago";
            } else if ($interval->h >= 1) {
                $time_message = ($interval->h == 1) ? "1 hour ago" : $interval->h . " hours ago";
            } else if ($interval->i >= 1) {
                $time_message = ($interval->i == 1) ? "1 minute ago" : $interval->i . " minutes ago";
            } else {
                $time_message = ($interval->s < 30) ? "Just now" : $interval->s . " seconds ago";
            }

            // Construct the HTML output
            $str .= "<div class='main_column column cursorp' onClick='javascript:toggle$id()'>
                        <div class='media'>
                            <a href='$added_by'><img src='$profile_pic' class='mr-3 profile_pic_post'></a>
                            <div class='media-body'>
                                <div class='deleteB' style='float:right;'>
                                    $delete_button
                                </div>
                                <h5 class='card-title post_name'><a href='$added_by'> $first_name $last_name </a></h5>
                                <h6 class='card-subtitle mb-2 text-muted post_time'>$time_message</h6>
                                <p class='card-text post_body'>$body</p>";

            if ($img != "") {
                $str .= "<img src='$img' class='img-fluid'>";
            }

            $str .= "<div class='newsFeedPostOptions centered-text'>
                        Comments()&nbsp;&nbsp;&nbsp;
                        <iframe src='like.php?post_id=$id' scrolling='no'></iframe>
                     </div>
                   </div>
                 </div>
                 <div class='post_comment' id='toggleComment$id' style='display:none;'>
                    <iframe src='comment_frame.php?post_id=$id' id='comment_iframe' frameborder='0'></iframe>
                 </div>
               </div>";
            
            echo $str;
        } else {
            echo "<p>No post found. If you followed a broken link, please report it to the site admin.</p>";
        }
    } else {
        echo "<p>No post found. If you followed a broken link, please report it to the site admin.</p>";
    }
}
}


?>

<script>
    //javascript to delete post 
    function deletePost(postId) {
        if (confirm("Are you sure you want to delete this post?")) {
            $.post("remove_post_home.php", { post_id: postId })
            .done(function(data) {
                if(data == "Success") {
                    location.reload();
                } else {
                    alert("Failed to delete post");
                }
            });
        }
    }

    $(document).ready(function() {
        $('.delete_button').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var postId = $(this).attr('id').replace('post', '');
            deletePost(postId);
        });
    });
</script>

</body>
</html>
