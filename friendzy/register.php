<?php
require 'config/config.php';
require 'includes/form_handlers/register_handler.php';
require 'includes/form_handlers/login_handler.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Friendzy</title>
    <link rel="sortcut icon" type="image/icon" href="assests/images/logo.png">
    
    <!-- CSS only -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css">
    <!-- JS, Popper.js, and jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>

   
    <script src="https://code.jquery.com/jquery-3.5.1.js" integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc=" crossorigin="anonymous"></script>
    <script src="assests/js/register.js"></script>
   <style>
    body{
    text-align: center;
    margin:0px;
    padding:0px;
}
.wrapper{
    height: 100vh;
}

input{
    margin: 5px;
}
input[type="submit"]{
    padding: 5px 10px 5px 10px;
    width: 100%;
    margin-top: 10px;
}
#first{
    padding: 20px;
    margin: 5px;
    border-radius: 7px;
}
#second{
    padding: 20px;
    padding-bottom: 5px;
    margin: 5px;
    border-radius: 7px;
    display: none;
}
.box-label
{
    text-align: left;
    border-bottom: 1px solid #ededed;
    font-family: Roboto Light;
    padding: 0px 0px 9px 0px;
    margin-bottom: 17px;
}
.signup
{
    font-size: 14px;
}
.form-control
{
    color: #000;
}
.alert-error
{
    font-size: 16px;
    color: red;
    border-color: #f5c6cb;
    width: 100%;
    border-radius: 7px;
}
h3{
     text-align: center;
      animation: register 2s forwards;
}
    input[type="text"],
    input[type="password"],
    input[type="email"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #c2bfbf;
      opacity: 1;
      transition: opacity 0.3s;
    }
    .alert-error
{
    font-size: 16px;
    color: red;
    border-color: #f5c6cb;
    width: 100%;
    border-radius: 7px;
}
    .toggle-password {
      position: absolute;
      top: 50%;
      right: 10px;
      transform: translateY(-50%);
      cursor: pointer;
    }.password-container {
      position: relative;
    }
    .login_box {
        width: 500px;
        margin: 20px auto;
        background: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border: 2px solid white;
        border-radius: 10px;
        background-image: url("assests/images/back3.gif");
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center center;
    }
    .login_box:hover {
        animation: change 2s forwards;
    }

    @keyframes change {
        from {
            box-shadow: 1px 1px 1px royalblue;
        }

        to {
            filter: drop-shadow(1px 1px 20px black);
        }
    }
   </style>
</head>
<body>
<img src="assests/images/logo.png" style="width: 120px; height: 100px; margin-top: 20px;filter: drop-shadow(1px 1px 2px black);">
    <?php

        if (isset($_POST['register_button'])) {
            echo '
                <script>
                    $(document).ready(function(){
                        $("#first").hide();
                        $("#second").show();
                    });
                </script>
            ';
        }

    ?>
    <div class="wrapper">
        <div class="login_box">
            <div id="first">
                <h3 class="box-label">Login!</h3>
                <form action="register.php" method="POST">

                    <span class="alert-error">
                        <?php if (in_array("Invalid credentials!<br>", $error_array)) echo "Invalid credentials!<br>"; ?>
                    </span>

                    <input type="email" name="log_email" class="form-control" placeholder="Email Address" value="<?php 
                        if (isset($_SESSION['log_email'])) {
                            echo $_SESSION['log_email'];
                        }
                    ?>" required>
                    <input type="password" name="log_password" class="form-control" placeholder="Password" required maxlength="8" minlength="8">
                    <input type="submit" name="login_button" class="btn btn-primary mb-2" value="Login!">
                    <a href="#" id="signup" class="signup">Need an account? Register Here!</a><br><br>
                    <a href="auth_username.php" id="" class="">Forgot password?</a>
                </form>
            </div>
            <div id="second">
                <h3 class="box-label">Register!</h3>
                <form action="register.php" method="POST">

                    <span class="alert-error">
                        <?php if (in_array("Email already in use<br>", $error_array)) echo "Email already in use<br>"; ?>
                        <?php if (in_array("Email invalid format<br>", $error_array)) echo "Email invalid format<br>"; ?>
                        <?php if (in_array("Emails don't match!<br>", $error_array)) echo "Emails don't match!<br>"; ?>
                        <?php if (in_array("Passwords don't match!<br>", $error_array)) echo "Passwords don't match!<br>"; ?>
                        <?php if (in_array("Password must be exactly 8 characters long, and include at least one letter, one number, and one special character.<br>", $error_array)) echo "Password must be exactly 8 characters long, and include at least one letter, one number, and one special character.<br>"; ?>
                        <?php if (in_array("You're all set! Go ahead and login!<br>", $error_array)) echo "You're all set! Go ahead and login!<br>"; ?>
                    </span>

                    <input type="text" name="reg_fname" class="form-control" placeholder="First Name" value="<?php 
                        if (isset($_SESSION['reg_fname'])) {
                            echo $_SESSION['reg_fname'];
                        }
                    ?>" required>
                    <input type="text" name="reg_lname" class="form-control" placeholder="Last Name" value="<?php 
                        if (isset($_SESSION['reg_lname'])) {
                            echo $_SESSION['reg_lname'];
                        }
                    ?>" required>
                    <input type="email" name="reg_email" class="form-control" placeholder="Email Address" value="<?php 
                        if (isset($_SESSION['reg_email'])) {
                            echo $_SESSION['reg_email'];
                        }
                    ?>" required>
                    <input type="email" name="reg_email2" class="form-control" placeholder="Confirm Email" value="<?php 
                        if (isset($_SESSION['reg_email2'])) {
                            echo $_SESSION['reg_email2'];
                        }
                    ?>" required>
                    <input type="text" name="reg_username" class="form-control" placeholder="Username" value="<?php 
                        if (isset($_SESSION['reg_username'])) {
                            echo $_SESSION['reg_username'];
                        }
                    ?>" required>
                    
                    <div class="mb-3 password-container">
                        <input id="password" class="form-control" type="password" name="reg_password" placeholder="Password" required minlength="8" maxlength="8">
                        <i class="bi bi-eye-slash toggle-password" id="togglePassword"></i>
                    </div>
                    <div class="mb-3 password-container">
                        <input id="password2" class="form-control" type="password" name="reg_password2" placeholder="Confirm Password" required minlength="8" maxlength="8">
                       
                    </div>

                    <input type="submit" name="register_button" class="btn btn-primary mb-2" value="Register">
                    <a href="#" id="signin" class="signup">Already have an account? Sign in Here!</a>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
      var passwordInput = document.getElementById('password');
      var toggleIcon = document.getElementById('togglePassword');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('bi-eye');
        toggleIcon.classList.add('bi-eye-slash');
      } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
      }
    });
    </script>
</body>
</html>
