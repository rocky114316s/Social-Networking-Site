<?php include("includes/header.php"); ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Profile</title>
    <link rel="sortcut icon" type="image/icon" href="assests/images/logo.png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
        }

        input[type="file"],
        textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #333;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #555;
        }

        .profile-image-wrapper {
            position: relative;
            width: 100px;
            height: 100px;
            margin: 0 auto 20px auto;
            border-radius: 50%;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid #ccc;
        }

        .profile-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .plus-icon {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #333;
            color: #fff;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hidden-input {
            display: none;
        }

        .uploaded-images {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .uploaded-images .profile-image-wrapper {
            width: 100px;
            height: 100px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Create Profile</h1>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="profile-image-wrapper">
                <img src="https://via.placeholder.com/100" alt="">
                <div class="plus-icon"><i class="bi bi-plus"></i></div>
                <input type="file" name="profile_pic" id="image" class="hidden-input">
            </div>
            <div class="mb-3">
                <input type="text" name="profile_name" class="form-control" placeholder="Profile Name" required>
            </div>
            <div class="mb-3">
                <textarea name="bio" class="form-control" placeholder="Bio" rows="3"></textarea>
            </div>
            <button type="submit" name="create_account">Set Profile</button>
        </form>
    </div>

    <?php
    if (isset($_POST['create_account'])) {
        $profile_name = mysqli_real_escape_string($con, $_POST['profile_name']);
        $bio = mysqli_real_escape_string($con, $_POST['bio']);
        $target = "assests/images/profile_pics/" . basename($_FILES['profile_pic']['name']);
        $image = $_FILES['profile_pic']['name'];

        $sql = "UPDATE users SET profile_pic='assests/images/profile_pics/$image', bio='$bio' WHERE username= '$_SESSION[username]'";
        $query = mysqli_query($con, $sql);

        if ($query) {
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)) {

                $sql = "SELECT profile_pic FROM users WHERE username='$_SESSION[username]'"; 
                $query = mysqli_query($con, $sql);
                if ($row = mysqli_fetch_assoc($query)) {
                    $profile_picture = htmlspecialchars($row['profile_pic']);
                    echo "<script>
                            document.querySelector('.profile-image-wrapper img').src = '$profile_picture';
                          </script>";
                }

                echo "<center>
                        <div style='width:500px; text-align:center' class='alert alert-success' role='alert'>
                          <i class='bi bi-check-circle-fill' style='font-size: 24px; margin-right: 8px;'></i>
                           Account created successfully!!
                        </div>
                      </center>";
                echo "<script>
                        setTimeout(function() {
                          window.location.href = 'index.php';
                        }, 2000); 
                      </script>";
            } else {
                echo "Failed to upload image.";
            }
        } else {
            echo "Failed to update database.";
        }

        mysqli_close($con);
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.querySelector('.profile-image-wrapper').addEventListener('click', () => {
            document.getElementById('image').click();
        });

        document.getElementById('image').addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    document.querySelector('.profile-image-wrapper img').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>
