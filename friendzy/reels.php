<?php include("includes/header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/icon" href="assests/images/logo.png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f9f9f9, #e0e0e0);
            font-family: 'Arial', sans-serif;
        }
        .container {
            margin-top: 30px;
        }
        .reel-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .reel {
            width: 100%;
            max-width: 600px;
            height: 80vh;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: rgba(0,0,0,0.2);
        }
        .reel:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 16px rgba(0,0,0,0.4);
        }
        .reel video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.3s ease;
        }
        .reel-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .reel:hover .reel-overlay {
            opacity: 1;
        }
        .reel-description {
            color: white;
            font-size: 16px;
            line-height: 1.4;
            text-shadow: 0 0 5px rgba(0,0,0,0.7);
            max-width: 80%;
            overflow: hidden;
        }
        .reel-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 10px;
        }
        .reel-actions i {
            font-size: 24px;
            color: white;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        .reel-actions i:hover {
            color: #007bff;
        }
        .loader {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 9999;
            display: none; /* Initially hidden */
        }
        .loader .spinner {
            width: 60px;
            height: 60px;
            border: 8px solid rgba(0,0,0,0.1);
            border-left-color: #007bff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        #loadMoreBtn {
            background-color: #007bff;
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 500;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        #loadMoreBtn:hover {
            background-color: #0056b3;
            box-shadow: 0 6px 12px rgba(0,0,0,0.4);
        }
        @media (max-width: 768px) {
            .reel {
                height: 60vh;
            }
        }
    </style>
</head>
<body>

<!-- Loader -->
<div id="loader" class="loader">
    <div class="spinner"></div>
</div>



<div class="container mt-5">
    <h1 class="text-center mb-4">Sprints</h1>
    <div class="reel-container" id="reelContainer"></div>
    <button id="loadMoreBtn" class="btn btn-primary">Load More</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let offset = 0;
        const limit = 10;

        // Show the loader initially
        document.getElementById('loader').style.display = 'block';

        function loadReels() {
            fetch(`fetch_reels.php?offset=${offset}`)
                .then(response => response.json())
                .then(data => {
                    const reelContainer = document.getElementById("reelContainer");
                    data.forEach(reel => {
                        const reelDiv = document.createElement("div");
                        reelDiv.className = "reel";

                        const video = document.createElement("video");
                        video.src = reel.video_path;
                        video.controls = false;
                        video.autoplay = false;
                        video.loop = true;
                        video.classList.add("lazy-video");

                        // Create Play/Pause button
                        const playPauseBtn = document.createElement("button");
                        playPauseBtn.className = "btn btn-secondary";
                        playPauseBtn.innerText = "Play";
                        playPauseBtn.addEventListener("click", () => togglePlayPause(video, playPauseBtn));

                        const overlay = document.createElement("div");
                        overlay.className = "reel-overlay";
                        
                        const description = document.createElement("div");
                        description.className = "reel-description";
                        description.innerText = reel.description;

                        const actions = document.createElement("div");
                        actions.className = "reel-actions";
                        actions.innerHTML = ` 
                            <i class="bi bi-heart" title="Like"></i>
                            <i class="bi bi-share" title="Share"></i>
                        `;

                        reelDiv.appendChild(video);
                        reelDiv.appendChild(overlay);
                        reelDiv.appendChild(description);
                        reelDiv.appendChild(actions);
                        reelDiv.appendChild(playPauseBtn);

                        reelContainer.appendChild(reelDiv);
                    });

                    setupIntersectionObserver();
                    offset += limit;

                    // Hide the loader when new content is loaded
                    document.getElementById('loader').style.display = 'none';
                })
                .catch(error => {
                    console.error("Error fetching reels:", error);
                    // Hide the loader if there's an error
                    document.getElementById('loader').style.display = 'none';
                });
        }

        function togglePlayPause(video, btn) {
            if (video.paused) {
                video.play();
                btn.innerText = "Pause";
            } else {
                video.pause();
                btn.innerText = "Play";
            }
        }

        function setupInfiniteScroll() {
            window.addEventListener("scroll", function() {
                if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight) {
                    loadReels();
                }
            });
        }

        document.getElementById("loadMoreBtn").addEventListener("click", loadReels);

        loadReels(); // Load reels on initial page load
        setupInfiniteScroll(); // Set up infinite scroll
    });

    function setupIntersectionObserver() {
        const options = {
            root: null,
            rootMargin: "0px",
            threshold: 0.5
        };

        const callback = (entries, observer) => {
            entries.forEach(entry => {
                const video = entry.target;
                if (entry.isIntersecting) {
                    video.play();
                } else {
                    video.pause();
                }
            });
        };

        const observer = new IntersectionObserver(callback, options);
        const videos = document.querySelectorAll(".lazy-video");
        videos.forEach(video => {
            observer.observe(video);
        });
    }
</script>
</body>
</html>
