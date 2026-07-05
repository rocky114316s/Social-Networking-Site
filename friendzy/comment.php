<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="sortcut icon" type="image/icon" href="assests/images/logo.png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.7.2/font/bootstrap-icons.min.css">
  </head>
  <body>
    <?php
    //include("includes/header.php");
    include "comment_frame.php";
    ?>
    <div class="container mt-5">
        <div class="row">
            <?php
            // Assuming $con is your database connection
            $id = $_POST['comment'];
            $posts_query = mysqli_query($con, "SELECT * FROM posts WHERE id='$id'");
            while ($row = mysqli_fetch_array($posts_query)) {
                $body = $row['body'];
                $date_added = $row['date_added'];
                $image_path = $row['image_path'];
            ?>
            <div class="col-md-4 mb-4">
                <div class="card post-card">
                    <?php if ($image_path) { ?>
                    <img src="<?php echo $image_path; ?>" class="card-img-top" alt="Post Image">
                    <?php } ?>
                    <div class="card-body">
                        <p class="card-text"><?php echo $body; ?></p>
                        <small class="text-muted">Posted on: <?php echo $date_added; ?></small>
                        <a href="#" class="text-decoration-none text-secondary">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
        
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz4fnFO9gybK4Dw+Kj8e10Pp6AY59HZZZyaGzwYlOyPPdGfy23aqB8FZ1i" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-qRmXi31IFLxmUhKme6N8mLV1m4CXgrK13Vhq8CsiFw02l7Ain1i0c5HGSzZDdvn0" crossorigin="anonymous"></script>
  </body>
</html>
