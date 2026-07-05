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

        #preview video {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }
#drop-zone.dragging {
    border-color: #007bff;
    background-color: #f8f9fa;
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
            <h5 class="card-title">Upload a Sprint</h5>
            <form action="upload_reel.php" method="post" enctype="multipart/form-data" onsubmit="return handleSubmit()">
                <div class="form-group">
                    <label for="video">Select Sprint to upload:</label>
                    <div id="drop-zone">
                        Drag & Drop Video Here or Click to Upload
                        <input type="file" name="reelVideo" id="video" class="form-control" accept="video/*" style="display:none;" required>
                    </div>
                    <div id="preview">
                        <p>Video Preview:</p>
                        <video id="preview-video" controls>
                            <source id="preview-video-source" src="#" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea name="description" id="description" class="form-control" rows="3" placeholder="Write something..." required></textarea>
                </div>
                
                <div class="loader" id="loader"></div>
                <button type="submit" name="post" class="btn btn-primary btn-block">Post</button>
                <button type="reset" class="btn btn-secondary btn-block">Cancel</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
 
const dropZone = document.getElementById('drop-zone');
const fileInput = document.getElementById('video');
const preview = document.getElementById('preview');
const previewVideo = document.getElementById('preview-video');
const previewVideoSource = document.getElementById('preview-video-source');
const loader = document.getElementById('loader');

// Click to trigger file input
dropZone.addEventListener('click', () => fileInput.click());

// Drag-and-drop functionality
dropZone.addEventListener('dragover', event => {
    event.preventDefault();
    dropZone.style.borderColor = '#007bff';
    dropZone.style.backgroundColor = '#f8f9fa';
});

dropZone.addEventListener('dragleave', () => {
    dropZone.style.borderColor = '#ccc';
    dropZone.style.backgroundColor = 'transparent';
});

dropZone.addEventListener('drop', event => {
    event.preventDefault();
    dropZone.style.borderColor = '#ccc';
    dropZone.style.backgroundColor = 'transparent';

    const file = event.dataTransfer.files[0];
    handleFile(file);
});

// File input change
fileInput.addEventListener('change', event => {
    const file = event.target.files[0];
    handleFile(file);
});

// File validation and preview generation
function handleFile(file) {
    if (!file) return;

    // Validate file size
    if (file.size > 50 * 1024 * 1024) { // 50MB limit
        alert("File size exceeds 50MB! Please select a smaller video.");
        fileInput.value = '';  // Clear the input field
        preview.style.display = 'none';  // Hide the preview
        return;
    }

    // Validate file type
    if (!file.type.startsWith('video/')) {
        alert("Invalid file type! Please upload a video.");
        fileInput.value = '';
        preview.style.display = 'none';
        return;
    }

    // Display video preview
    const fileURL = URL.createObjectURL(file);
    previewVideoSource.src = fileURL;
    previewVideo.load();
    preview.style.display = 'block';
}

// Handle form submission
function handleSubmit(event) {
    const file = fileInput.files[0];
    if (!file) {
        alert("Please upload a video.");
        event.preventDefault(); // Prevent form submission
        return false;
    }
    loader.style.display = 'block'; // Show loader
    return true;
}
</script>


</body>
</html>
