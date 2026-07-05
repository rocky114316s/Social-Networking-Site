<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="sortcut icon" type="image/icon" href="assests/images/logo.png">
    
    <title>Forgot password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
        font-size: 20px;
    }

    .forgot_pass_username-form-container {
        width: 485px;
        margin: 50px auto;
        background: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border: 2px solid white;
        border-radius: 10px;
        background-image: url("assests/images/back3.gif");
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
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
    }

    button:hover {
        background: seagreen;
        box-shadow: 1px 1px 20px seagreen;
    }

    .forgot_pass_username-form-container:hover {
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
    <center><img src="assests/images/logo.png" style="width: 120px; height: 100px; margin-top: 20px;filter: drop-shadow(1px 1px 2px black);"></center>
    <div class="forgot_pass_username-form-container">
        <h1>Forgot password</h1><br>

        <form method="POST" action="">

            <div class="mb-3">
                <input class="form-control" type="text" name="username" placeholder="username" required>
            </div>
            <button type="submit" name="submit_user">Submit</button>
        </form>
    </div>
    <?php
    include "config/config.php";
    if (isset($_POST['submit_user'])) {
        $username = $_POST['username'];
        $sql = "SELECT username FROM users WHERE username='$username'";
        $query = mysqli_query($con, $sql);
        if ($query) {
            if (mysqli_num_rows($query) == 0) {
                echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Username does not exist!!',
                    showConfirmButton: true,
                });
                </script>";
            } else {
                $sql_email = "SELECT email, username FROM users WHERE username='$username'";
                $query_email = mysqli_query($con, $sql_email);

                if ($query_email) {
                    if (mysqli_num_rows($query_email) > 0) {
                        while ($row = mysqli_fetch_assoc($query_email)) {

                            $mail = $row['email'];
                            $s_uname = $row['username'];
                            if ($mail) {
                                $random = rand(100000, 500000);
                                $_SESSION['ran_otp_forgot'] = $random;
                                $message = "
                                <html>
                                <head>
                                    <title>Authentication</title>
                                </head>
                                <body>
                                    <img src='https://github.com/226240307005/test_img/blob/main/friendzy.jpeg?raw=true' alt='Friendzy Logo' width='600' height='400' style='border-radius:100px;'>
                                    <p>Username: $s_uname</p>
                                    <p>OTP is: $random</p>
                                    <p>click to get password: http://localhost/friendzy/forgot_pass_email.php</p>
                                    <p>This is a one-time password. Do not share OTP with anyone!</p>
                                </body>
                                </html>
                                ";

                                // Set content-type header for HTML email
                                $headers = "MIME-Version: 1.0" . "\r\n";
                                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                                $headers .= 'From: <bhavsaryash823@gmail.com>' . "\r\n";

                                $mail_sent = mail($mail, "Authentication", $message, $headers);

                                if ($mail_sent) {
                                    echo "<script>
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success',
                                        text: 'OTP has been sent to your email id!!',
                                        showConfirmButton: true,
                                    });
                                    </script>";

                                    $sql_insert_mail = "UPDATE users SET email= '$mail' WHERE username= '$s_uname' ";
                                    $query_insert_mail = mysqli_query($con, $sql_insert_mail);
                                    exit;
                                } else {
                                    echo "<script>
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Something went wrong! Please check your internet connection!!',
                                        showConfirmButton: true,
                                    });
                                    </script>";
                                    exit;
                                }
                            } else {
                                echo "<script>
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'No email found for the provided username.',
                                    showConfirmButton: true,
                                });
                                </script>";
                            }
                        }
                    }
                }
            }
        }
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</body>

</html>
