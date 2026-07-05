<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="sortcut icon" type="image/icon" href="assests/images/logo.png">
    
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <style>
    body {
      background: linear-gradient(to right, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.9)), url('https://images.unsplash.com/photo-1506748686214e9df14b9d6b4e4a5e5d6b5e62c4a2f0') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-container {
      max-width: 400px;
      width: 100%;
      padding: 30px;
      background: rgba(0, 0, 0, 0.8);
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
    }
    .login-header h2 {
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
      color: #f8f9fa;
      margin-bottom: 20px;
    }
    .login-footer p {
      color: #f8f9fa;
      font-size: 14px;
    }
    .form-control {
      border-radius: 8px;
      border: 1px solid #ccc;
      background-color: #333;
      color: #fff;
    }
    .form-control::placeholder {
      color: #aaa;
    }
    .btn-primary {
      background: linear-gradient(90deg, rgba(0, 123, 255, 1) 0%, rgba(0, 63, 255, 1) 100%);
      border: none;
      border-radius: 8px;
      font-weight: 600;
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, rgba(0, 63, 255, 1) 0%, rgba(0, 123, 255, 1) 100%);
    }
    .btn-primary:focus {
      box-shadow: none;
    }
  </style>
</head>
<body>
  
  <div class="login-container">
    <div class="login-header">
      <h2>Admin Login</h2>
    </div>
    <form action="" method="POST">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
      </div>
      <div class="d-grid">
        <button type="submit" class="btn btn-primary" name="login">Login</button>
      </div>
    </form>
    <div class="login-footer mt-4">
      <p class="text-center">&copy; 2024 Friendzy</p>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
  <?php
  include "config/config.php";
  if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $_SESSION['admin'] = $username;
    $query = mysqli_query($con, "SELECT username, password FROM admin WHERE username='$username'");
    if($query && mysqli_num_rows($query) > 0) {
      $row = mysqli_fetch_assoc($query);
      if(($row['password'] == $password) && ($row['username'] == $username)) {
        echo "<script>
                Swal.fire({
                  icon: 'success',
                  title: 'Login Successful wait a second',
                  text: 'Welcome!',
                  timer: 3000,
                  showConfirmButton: false
                }).then(function() {
                  window.location.href = 'admin_dashboard.php';
                });
              </script>";
      } else {
        echo "<script>
                Swal.fire({
                  icon: 'error',
                  title: 'Login Failed',
                  text: 'Incorrect username or password!',
                });
              </script>";
      }
    } else {
      echo "<script>
              Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: 'Incorrect username or password!',
              });
            </script>";
    }
  }
  ?>
</body>
</html>
