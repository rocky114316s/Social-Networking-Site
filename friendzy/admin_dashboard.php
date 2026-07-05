<?php
// Include the database configuration file
include "config/config.php";
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
// Handle delete request
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $deleteQuery = "DELETE FROM users WHERE id = $id";
    if (mysqli_query($con, $deleteQuery)) {
        $_SESSION['message'] = 'User deleted successfully.';
        $_SESSION['alert-type'] = 'success';
    } else {
        $_SESSION['message'] = 'Error deleting user: ' . mysqli_error($con);
        $_SESSION['alert-type'] = 'danger';
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle edit request
if (isset($_POST['action']) && $_POST['action'] == 'edit' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $firstName = mysqli_real_escape_string($con, $_POST['first_name']);
    $lastName = mysqli_real_escape_string($con, $_POST['last_name']);
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    $updateQuery = "UPDATE users SET first_name='$firstName', last_name='$lastName', email='$email', password='$password' WHERE id = $id";
    if (mysqli_query($con, $updateQuery)) {
        $_SESSION['message'] = 'User updated successfully.';
        $_SESSION['alert-type'] = 'success';
    } else {
        $_SESSION['message'] = 'Error updating user: ' . mysqli_error($con);
        $_SESSION['alert-type'] = 'danger';
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Query to select all users
$result = mysqli_query($con, "SELECT * FROM users");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="sortcut icon" type="image/icon" href="assests/images/logo.png">
    
  <title>Admin - Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    body {
      background: #f4f7f9;
      font-family: 'Poppins', sans-serif;
      padding-top: 20px;
    }
    .container {
      max-width: 1200px;
    }
    .btn-edit {
      color: #ffc107;
    }
    .btn-edit:hover {
      color: #e0a800;
    }
    .btn-delete {
      color: #dc3545;
    }
    .btn-delete:hover {
      color: #c82333;
    }
    .alert .icon {
      margin-right: 10px;
    }
    .card {
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border: none;
    }
    .card-header {
      background: #007bff;
      color: #fff;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }
    .card-footer {
      background: #f8f9fa;
      border-bottom-left-radius: 10px;
      border-bottom-right-radius: 10px;
    }
    .table-striped tbody tr:nth-of-type(odd) {
      background-color: #f8f9fa;
    }
    .modal-content {
      border-radius: 10px;
    }
    .modal-header {
      background: #007bff;
      color: #fff;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }
    .modal-footer {
      background: #f8f9fa;
      border-bottom-left-radius: 10px;
      border-bottom-right-radius: 10px;
    }
    .modal-title {
      font-weight: bold;
    }
    .form-control {
      border-radius: 5px;
    }
    .btn-primary {
      background-color: #007bff;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0056b3;
    }
    .btn-secondary {
      background-color: #6c757d;
      border: none;
    }
    .btn-secondary:hover {
      background-color: #5a6268;
    }
    .table th {
      color: #343a40;
      font-weight: bold;
    }
    .table td {
      color: #495057;
    }
    .table a {
      text-decoration: none;
    }
  </style>
</head>
<body>
  <form action="admin_logout.php">
  <button type="submit" style="
    background-color: #f44336; 
    color: white; 
    border: none; 
    padding: 10px 20px; 
    font-size: 16px; 
    cursor: pointer; 
    border-radius: 5px; float: right;">
    Logout
  </button>
</form><br><br>

  <div class="container">
    <?php if (isset($_SESSION['message'])): ?>
      <div class="alert alert-<?php echo htmlspecialchars($_SESSION['alert-type']); ?>" role="alert">
        <i class="icon <?php echo ($_SESSION['alert-type'] == 'success') ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'; ?>"></i>
        <?php
          echo htmlspecialchars($_SESSION['message']);
          unset($_SESSION['message']);
          unset($_SESSION['alert-type']);
        ?>
      </div>
    <?php endif; ?>
    <div class="card">
      <div class="card-header">
        <h2 class="mb-0">Users List</h2>
      </div>
      <div class="card-body">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>First Name</th>
              <th>Last Name</th>
              <th>Username</th>
              <th>Email</th>
              <th>Password</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
              <?php while ($user = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td><?php echo htmlspecialchars($user['id']); ?></td>
                  <td><?php echo htmlspecialchars($user['first_name']); ?></td>
                  <td><?php echo htmlspecialchars($user['last_name']); ?></td>
                  <td><?php echo htmlspecialchars($user['username']); ?></td>
                  <td><?php echo htmlspecialchars($user['email']); ?></td>
                  <td><?php echo htmlspecialchars($user['password']); ?></td>
                  <td>
                    <a href="#editModal" class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#editModal" data-id="<?php echo htmlspecialchars($user['id']); ?>" data-first_name="<?php echo htmlspecialchars($user['first_name']); ?>" data-last_name="<?php echo htmlspecialchars($user['last_name']); ?>" data-username="<?php echo htmlspecialchars($user['username']); ?>" data-email="<?php echo htmlspecialchars($user['email']); ?>" data-password="<?php echo htmlspecialchars($user['password']); ?>">Edit</a>
                    <a href="?action=delete&id=<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center">No users found</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="card-footer text-center">
        <p>&copy; 2024 Friendzy</p>
      </div>
    </div>
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="POST">
          <div class="modal-body">
            <input type="hidden" name="id" id="edit-id">
            <div class="mb-3">
              <label for="edit-first_name" class="form-label">First Name</label>
              <input type="text" class="form-control" id="edit-first_name" name="first_name" required>
            </div>
            <div class="mb-3">
              <label for="edit-last_name" class="form-label">Last Name</label>
              <input type="text" class="form-control" id="edit-last_name" name="last_name" required>
            </div>
            <div class="mb-3">
              <label for="edit-username" class="form-label">Username</label>
              <input type="text" class="form-control" id="edit-username" name="username" required disabled>
              <small class="form-text text-muted"><p style="color:red">Username cannot be updated<p></small>
            </div>
            <div class="mb-3">
              <label for="edit-email" class="form-label">Email</label>
              <input type="email" class="form-control" id="edit-email" name="email" required>
            </div>
            <div class="mb-3">
              <label for="edit-password" class="form-label">Password</label>
              <input type="password" class="form-control" id="edit-password" name="password" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" name="action" value="edit">Save changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script>
    // Populate the edit modal with data
    var editModal = document.getElementById('editModal')
    editModal.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget
      var id = button.getAttribute('data-id')
      var firstName = button.getAttribute('data-first_name')
      var lastName = button.getAttribute('data-last_name')
      var username = button.getAttribute('data-username')
      var email = button.getAttribute('data-email')
      var password = button.getAttribute('data-password')

      var modal = editModal.querySelector('form')
      modal.querySelector('#edit-id').value = id
      modal.querySelector('#edit-first_name').value = firstName
      modal.querySelector('#edit-last_name').value = lastName
      modal.querySelector('#edit-username').value = username
      modal.querySelector('#edit-email').value = email
      modal.querySelector('#edit-password').value = password
    })
  </script>
</body>
</html>
<?php
// Close the database connection
mysqli_close($con);
?>