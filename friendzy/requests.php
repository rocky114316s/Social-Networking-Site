<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/icon" href="assets/images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style type="text/css">
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        h3 {
            font-weight: bold;
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        .main_column {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            padding: 25px;
            max-width: 500px;
            margin-top: 24px;
        }

        .friend_requests {
            margin: 10px 0;
            padding: 15px 10px;
            border-radius: 6px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .friend_requests:hover {
            background-color: #f1f5f9;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        label {
            font-size: 16px;
            color: #444;
            margin-bottom: 5px;
            display: block;
        }

        a {
            text-decoration: none;
            font-weight: bold;
            color: #007bff;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #0056b3;
        }

        .btn {
            border-radius: 20px;
            padding: 8px 15px;
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            color: #fff;
        }

        .btn-success:hover {
            background-color: #218838;
            transform: scale(1.05);
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #c82333;
            transform: scale(1.05);
        }

        hr {
            border: 0;
            height: 1px;
            background-color: #ddd;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<?php 
include("includes/header.php");

if (isset($_POST['action'])) {
    $user_from = $_POST['user_from'];
    $action = $_POST['action'];
    
    if ($action == 'accept') {
        $add_friend_query1 = mysqli_query($con, "UPDATE users SET friend_array=CONCAT(friend_array,'$user_from,') WHERE username='$userLoggedIn'");
        $add_friend_query2 = mysqli_query($con, "UPDATE users SET friend_array=CONCAT(friend_array,'$userLoggedIn,') WHERE username='$user_from'");
        $update_following_query1 = mysqli_query($con, "UPDATE users SET num_followings=num_followings+1 WHERE username='$userLoggedIn'");
        $update_following_query2 = mysqli_query($con, "UPDATE users SET num_followings=num_followings+1 WHERE username='$user_from'");
        $delete_query = mysqli_query($con, "DELETE FROM friend_requests WHERE user_to='$userLoggedIn' AND user_from='$user_from'");
        $message = "You are now friends!";
    } elseif ($action == 'ignore') {
        $delete_query = mysqli_query($con, "DELETE FROM friend_requests WHERE user_to='$userLoggedIn' AND user_from='$user_from'");
        $message = "Request Ignored.";
    }

    header("Location: requests.php");
    exit();
}
?>

<center>
    <div class="main_column">
        <h3>Friend Requests</h3>
        <hr>
        <?php
        $query = mysqli_query($con, "SELECT * FROM friend_requests WHERE user_to='$userLoggedIn'");
        if (mysqli_num_rows($query) == 0) {
            echo "<p style='text-align:center;'>No friend requests right now</p>";
        } else {
            while ($row = mysqli_fetch_array($query)) {
                $user_from = $row['user_from'];
                $user_from_obj = new User($con, $user_from);
        ?>
            <div class="friend_requests">
                <label><a href='<?php echo $user_from_obj->getUsername(); ?>'><?php echo $user_from_obj->getFirstAndLastName(); ?></a> sent you a friend request</label>
                <form action="requests.php" method="POST"> 
                    <input type="hidden" name="user_from" value="<?php echo $user_from; ?>">
                    <input type="submit" name="action" value="accept" class="btn btn-success">
                    <input type="submit" name="action" value="ignore" class="btn btn-danger">
                </form>
            </div>
        <?php
            }
        }
        ?>
    </div>
</center>

</body>
</html>
