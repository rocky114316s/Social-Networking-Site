<?php
require 'friendzy//config/config.php';
include("includes/classes/User.php");
include("includes/classes/Post.php");
include("includes/classes/Message.php");
include("includes/classes/Notification.php");
 

/*if(isset($_SESSION['username']))
{
    $userLoggedIn = $_SESSION['username'];
    $user_details_query = mysqli_query($con, "SELECT * FROM users WHERE username='$userLoggedIn'");
    $user = mysqli_fetch_array($user_details_query);
}else{
    header("Location: register.php");
}
*/


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="icon" type="image/icon" href="images//friendzy.jpeg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <style>
        .profile-image-wrapper {
            position: relative;
            width: 100px;
            height: 100px;
            margin: 0 auto 20px auto;
            border-radius: 50%;
            overflow: hidden;
            cursor: pointer;
        }

        .profile-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

       
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
        }
        .sidebar {
            width: 250px;
            background-color: #fff;
            height: 100vh;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            padding-top: 20px;
        }
        .sidebar a {
            display: block;
            padding: 15px;
            text-decoration: none;
            color: #333;
            font-size: 18px;
            margin: 5px 0;
        }
        .sidebar a:hover {
            background-color: #f0f0f0;
        }
        .sidebar a i {
            margin-right: 10px;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
        }
    </style>
    <!-- Link to Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="top_bar" style="">
        <div class="logo">
            <p style="float: left; width: 21%;">
                 <a href="index.php"> <img src="assests/images/misc/logo.png"/> </a>
            </p>
             <div class="search" style="float: right; width: 79%;">
                <div class="search_bar_area"><form action="search.php" method="GET" name="search_form">
                        <input type="text" onkeyup="getLiveSearchUsers(this.value, '<?php echo $userLoggedIn ?>')" name="q" placeholder="Search..." autocomplete="off" id="search_text_input" class="search_bar">
                        <div class="search_button button_holder"><ion-icon name="search"></ion-icon></div>
                </form> </div>
                <div class="search_results_area">
                    <div class="search_results"></div>
                    <div class="search_results_footer_empty"></div>
                 </div>
             </div>
        </div>
        <?php
                //Unread messages
                $messages = new Message($con, $userLoggedIn);
                $num_messages = $messages->getUnreadNumber();


                //Unread notifications
                $notifications = new Notification($con, $userLoggedIn);
                $num_notifications = $notifications->getUnreadNumber();


                //Unseen Friend Request
                $requests = new User($con, $userLoggedIn);
                $num_requests = $requests->getFriendRequestNumber();
            ?>

    <div class="sidebar">
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
       <a href="requests.php">

                <ion-icon name="person-add"></ion-icon>
                <?php 

                if($num_requests>0)
                {
                    echo '<span class="notification_baddge" id="unread_message">'.$num_requests.'</span>';
                }

                ?>
            </a>
        <a href="#"><i class="fas fa-compass"></i> Explore</a>
        <a href="#"><i class="fas fa-envelope"></i> Messages</a>
        <a href="#"><i class="fas fa-film"></i> Reels</a>
        <a href="#"><i class="fas fa-heart"></i> Notifications</a>
        <a href="#"><i class="fas fa-users"></i> People</a>
        <a href="#"><i class="fas fa-plus-circle"></i> Create</a>
        <a href="profile.php"><i class="fas fa-user-circle"></i> Profile</a>
    </div>
   <!-- <header class="container-fluid">
    
        <div class="story" style="background-color: ghostwhite; width: 104%; height: 100px;">
            <div class="round">
                <label for='image' class='profile-image-wrapper'>
                        <img src='https://via.placeholder.com/100' alt=''>
                    </label>


            </div>
       
    </div>
</header>-->

    <div class="content">
         


    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>

</body>
</html>