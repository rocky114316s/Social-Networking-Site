<!doctype html>
<html lang="en">
<?php
session_start();
?>

<head>
    <meta charset="utf-8">
    <link rel="sortcut icon" type="image/icon" href="assests/images/logo.png">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Authentication</title>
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

        .registration-form-container {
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
   <center><img src="assests/images/logo.png" style="width: 120px; height: 100px; margin-top: 20px;filter: drop-shadow(1px 1px 2px black);"></center>
    <div class="registration-form-container">
        <b><i>
                <h1>Authentication</h1>
            </i></b><br>
        <form method="post">

            <div class="mb-3">
                <input class="form-control" type="text" name="otp" placeholder="XXXXXX" required>
            </div>
            <div class="row">
                <div class="col-6">
                    <button name="prv">
                        <a href="auth_username.php" style="color:white; text-decoration:none;">← OTP not sent</a>
                    </button>
                </div>
                <div class="col-6">
                    <button type="submit" name="submitotp">Submit OTP</button>
                </div>
            </div>
        </form>
    </div>
    <?php
    if (isset($_POST["submitotp"])) {
        $r_otp = $_SESSION['ran_otp_forgot'];
        $u_otp = $_POST['otp'];
        if ($r_otp == $u_otp) {
            echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: 'OTP verified successfully!',
                showConfirmButton: false,
                timer: 2000
            }).then(function() {
                window.location.href = 'forgot_pass_update.php';
            });
            </script>";
            exit;
        } else {
            echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Invalid OTP, please enter a valid OTP!',
                showConfirmButton: true
            });
            </script>";
        }
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</body>

</html>
