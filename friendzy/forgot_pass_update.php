<?php
include "config//config.php";
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="sortcut icon" type="image/icon" href="assests/images/logo.png">
    
    <title>Update password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
        font-size: 20px;
    }

    .registration-form-container {
        width: 500px;
        margin: 50px auto;
        background: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border: 2px solid white;
        border-radius: 10px;

    }

    a:hover {
        filter: drop-shadow(1px 1px 20px black);
    }

    img:hover {

        filter: drop-shadow(1px 1px 20px seagreen);

    }

    a:hover {
        color: royalblue;
        filter: drop-shadow(1px 1px 20px black);

    }

    a {
        color: black;
    }


    h1 {
        text-align: center;
        animation: register 2s forwards;
        font: bold;
        font-size: 50px;
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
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

    .password-container {
        position: relative;
    }

    .toggle-password {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        cursor: pointer;
    }

    button {
        width: 100%;
        padding: 10px;
        background: #333;
        color: #fff;
        border: none;
        cursor: pointer;
        border-radius: 10px;
        transition: background 0.3s;
    }

    button:hover {
        background: seagreen;
        box-shadow: 1px 1px 20px seagreen;
    }

    .registration-form-container:hover {
        animation: change 2s forwards;
    }

    @keyframes register {
        from {
            filter: drop-shadow(5px 5px 5px white);
        }

        to {
            filter: drop-shadow(5px 5px 5px royalblue);
        }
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

    <div class="registration-form-container">
        <h1>Update password</h1><br>
        <div class="logo text-center container" style="border-radius:200px;width:150px; background-color:ghostwhite">
            <img src="user.webp">
        </div>
        <form method="POST" action="forgot_pass_update.php">
            <div class="mb-3">
                <input class="form-control" type="text" name="username" placeholder="Username" required>
            </div>

            <div class="mb-3 password-container">
                <input id="password" class="form-control" type="password" name="new_password" placeholder="New Password"
                    required maxlength="8" minlength="8">
                <i class="bi bi-eye toggle-password" id="togglePassword"></i>
            </div>
            <div class="mb-3 password-container">
                <input id="repassword" class="form-control" type="password" name="re_new_password"
                    placeholder="Confirm New Password" required>

            </div>
            <div class="row">
                <div class="col-12">
                    <button type="submit" name="update_pass">Update password</button>
                </div>
            </div>
        </form>

    </div>
    <?php
    

    if (isset($_POST['update_pass'])) {
        $pass = $_POST['new_password'];
        $repass = $_POST['re_new_password'];

       function validate_password($pass)
    {
      // Check if the password is exactly 8 characters long
      if (strlen($pass) !== 8) {
        return false;
      }

      // Check if the password contains at least one letter
      if (!preg_match('/[a-zA-Z]/', $pass)) {
        return false;
      }

      // Check if the password contains at least one number
      if (!preg_match('/\d/', $pass)) {
        return false;
      }

      // Check if the password contains at least one special character
      if (!preg_match('/[\W_]/', $pass)) {
        return false;
      }

      return true;
    }
        // Example usage
        if ($pass !== $repass) {
            echo "<center>
        <div style='width:500px; text-align:center' class='alert alert-danger' role='alert'>
            <svg xmlns='http://www.w3.org/2000/svg' class='bi bi-exclamation-triangle-fill flex-shrink-0 me-2'
                viewBox='0 0 16 16' role='0img' aria-label='Warning:' style='width: 24px; height: 24px;'>
                <path
                    d='M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z' />
            </svg>
            Password doesn't match!!!
        </div>
    </center>";
        } elseif (!validate_password($pass)) {
            echo "<center>
        <div style='width:500px; text-align:center' class='alert alert-danger' role='alert'>
            <svg xmlns='http://www.w3.org/2000/svg' class='bi bi-exclamation-triangle-fill flex-shrink-0 me-2'
                viewBox='0 0 16 16' role='0img' aria-label='Warning:' style='width: 24px; height: 24px;'>
                <path
                    d='M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z' />
            </svg>
            Invalid password, password must contain 8 characters, special character, and numbers!!!
        </div>
    </center>";
        } else {
            $uname = $_POST['username'];
            $sql = "UPDATE users SET password='$pass' WHERE username='$uname'";
            $query_inser = mysqli_query($con, $sql);

            echo "<center>
            <div style='width:500px; text-align:center' class='alert alert-success' role='alert'>
              <i class='bi bi-check-circle-fill' style='font-size: 24px; margin-right: 8px;'></i>
              Password Updated successfully!!
            </div>
          </center>";
            echo "<script>
          setTimeout(function() {
            window.location.href = 'register.php';
          }, 2000); 
          </script>";
            exit;
        }
    }

    ?>






    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
    <script>
    document.getElementById('togglePassword').addEventListener('click', function() {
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