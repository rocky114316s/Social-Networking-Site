<?php include("includes/header.php"); ?><br>
<?php include("includes/device_check.html"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Post</title>
    <link rel="shortcut icon" type="image/icon" href="assets/images/logo.png">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f9f9fb;
            font-family: 'Arial', sans-serif;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .card-title {
            font-size: 1.8rem;
            font-weight: bold;
            text-align: center;
            color: #333;
        }

        .form-control {
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid #ccc;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        button[type="submit"] {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: bold;
            padding: 10px;
            transition: all 0.3s ease;
        }

        button[type="submit"]:hover {
            background: linear-gradient(45deg, #0056b3, #003f7f);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        button[type="reset"] {
            background-color: #6c757d;
            color: white;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: bold;
            padding: 10px;
        }

        button[type="reset"]:hover {
            background-color: #5a6268;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }

        textarea {
            resize: none;
        }

        #drop-zone {
            border: 2px dashed #ccc;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        #drop-zone:hover {
            border-color: #007bff;
            background-color: #f8f9fa;
        }

        #preview {
            margin-top: 15px;
            display: none;
            text-align: center;
        }

        #preview img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .loader {
            border: 5px solid #f3f3f3;
            border-radius: 50%;
            border-top: 5px solid #007bff;
            width: 30px;
            height: 30px;
            animation: loader 1s linear infinite;
            display: none;
            margin: 20px auto;
        }

        @keyframes loader {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 576px) {
            .card-body {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Upload a Post</h5>
            <form action="upload_post_db.php" method="post" enctype="multipart/form-data" onsubmit="return handleSubmit()">
                <div class="form-group">
                    <label for="image">Select image to upload:</label>
                    <div id="drop-zone">
                        Drag & Drop Image Here or Click to Upload
                        <input type="file" name="post_image" id="image" class="form-control" accept="image/*" style="display:none;" required>
                    </div>
                    <div id="preview">
                        <p>Image Preview:</p>
                        <img id="preview-img" src="#" alt="Preview">
                    </div>
                </div>
                <div class="form-group">
                    <label for="caption">Caption:</label>
                    <textarea name="caption" id="caption" class="form-control" rows="3" placeholder="Write something..." required></textarea>
                </div>
                <div class="loader" id="loader"></div>
                <button type="submit" name="post" class="btn btn-primary btn-block">Post</button>
                <button type="reset" class="btn btn-secondary btn-block">Cancel</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('image');
    const preview = document.getElementById('preview');
    const previewImg = document.getElementById('preview-img');

    dropZone.addEventListener('click', () => fileInput.click());

    dropZone.addEventListener('dragover', event => {
        event.preventDefault();
        dropZone.style.borderColor = '#007bff';
        dropZone.style.backgroundColor = '#f8f9fa';
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.style.borderColor = '#ccc';
        dropZone.style.backgroundColor = '';
    });

    dropZone.addEventListener('drop', event => {
        event.preventDefault();
        dropZone.style.borderColor = '#ccc';
        dropZone.style.backgroundColor = '';

        const file = event.dataTransfer.files[0];
        if (file) {
            fileInput.files = event.dataTransfer.files; // Sync with file input
            displayPreview(file);
        }
    });

    fileInput.addEventListener('change', event => {
        const file = event.target.files[0];
        if (file) {
            displayPreview(file);
        }
    });

    function displayPreview(file) {
        if (!file.type.startsWith('image/')) {
            alert('Please upload an image file.');
            return;
        }

        const reader = new FileReader();
        reader.onload = e => {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    function handleSubmit() {
        const loader = document.getElementById('loader');
        loader.style.display = 'block';
        return true;
    }
</script>
</body>
</html>
