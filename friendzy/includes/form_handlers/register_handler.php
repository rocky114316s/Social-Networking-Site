<?php

$error_array = array(); // Holds error messages

if (isset($_POST['register_button'])) {
    // Registration form values

    $fname = strip_tags($_POST['reg_fname']); // Remove HTML tags
    $fname = str_replace(' ', '', $fname); // Remove spaces
    $fname = ucfirst(strtolower($fname)); // Uppercase first letter
    $_SESSION['reg_fname'] = $fname; // Stores first name into session variable

    $lname = strip_tags($_POST['reg_lname']); // Remove HTML tags
    $lname = str_replace(' ', '', $lname); // Remove spaces
    $lname = ucfirst(strtolower($lname)); // Uppercase first letter
    $_SESSION['reg_lname'] = $lname; // Stores last name into session variable

    $em = strip_tags($_POST['reg_email']); // Remove HTML tags
    $em = str_replace(' ', '', $em); // Remove spaces
    $em = strtolower($em); // Uppercase first letter
    $_SESSION['reg_email'] = $em; // Stores email into session variable

    $em2 = strip_tags($_POST['reg_email2']); // Remove HTML tags
    $em2 = str_replace(' ', '', $em2); // Remove spaces
    $em2 = strtolower($em2); // Uppercase first letter
    $_SESSION['reg_email2'] = $em2; // Stores email2 into session variable

    $username = strip_tags($_POST['reg_username']); // Remove HTML tags
    $username = str_replace(' ', '', $username); // Remove spaces
    $_SESSION['reg_username'] = $username; // Stores username into session variable

    $password = strip_tags($_POST['reg_password']); // Remove HTML tags
    $password2 = strip_tags($_POST['reg_password2']); // Remove HTML tags

    $date = date("Y-m-d"); // Current date

    // Check if emails match
    if ($em == $em2) {
        // Check if email is in valid format
        if (filter_var($em, FILTER_VALIDATE_EMAIL)) {
            $em = filter_var($em, FILTER_VALIDATE_EMAIL);

            // Check if email already exists
            $e_check = mysqli_query($con, "SELECT email FROM users WHERE email='$em'");

            // Count the number of rows returned
            $num_rows = mysqli_num_rows($e_check);

            if ($num_rows > 0) {
                array_push($error_array, "Email already in use<br>");
            }
        } else {
            array_push($error_array, "Email invalid format<br>");
        }
    } else {
        array_push($error_array, "Emails don't match!<br>");
    }

    // Check if passwords match
    if ($password != $password2) {
        array_push($error_array, "Passwords don't match!<br>");
    } else {
        // Validate password strength
        $password = htmlspecialchars($password);
        $pattern = "/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8}$/";
        if (strlen($password) < 8 || strlen($password) > 8 || !preg_match($pattern, $password)) {
            array_push($error_array, "Password must be exactly 8 characters long, and include at least one letter, one number, and one special character.<br>");
        }
    }

    // If there are no errors
    if (empty($error_array)) {
        //$password = md5($password); // Encrypt password before sending to database

        // Generate username if already taken
        $username_check = mysqli_query($con, "SELECT username FROM users WHERE username='$username'");
        $i = 0;
        while (mysqli_num_rows($username_check) != 0) {
            $i++;
            $username = $username . "_" . $i;
            $username_check = mysqli_query($con, "SELECT username FROM users WHERE username='$username'");
        }

        // Profile picture assignment
        $rand = rand(1, 2);
        if ($rand == 1)
            $profile_pic = "assests/images/profile_pics/defaults/head_blue.png";
        else if ($rand == 2)
            $profile_pic = "assests/images/profile_pics/defaults/head_green.png";

        $query = mysqli_query($con, "INSERT INTO users VALUES ('', '$fname', '$lname', '$username', '$em', '$password', '$date', '$profile_pic', '0', '0', 'no', ',','','')");

        array_push($error_array, "You're all set! Go ahead and login!<br>");

        // Clear session variables
        $_SESSION['reg_fname'] = "";
        $_SESSION['reg_lname'] = "";
        $_SESSION['reg_email'] = "";
        $_SESSION['reg_email2'] = "";
        $_SESSION['reg_username'] = "";
    }
}
?>
