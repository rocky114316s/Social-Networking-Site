<?php
$query = mysqli_query($con, "SELECT * FROM reels ORDER BY created_at DESC");

while($row = mysqli_fetch_array($query)) {
    $videoUrl = $row['video_url'];
    $thumbnailUrl = $row['thumbnail_url'];
    $description = $row['description'];
    $userId = $row['user_id'];

    // Fetch user details
    $userQuery = mysqli_query($con, "SELECT username, profile_pic FROM users WHERE id='$userId'");
    $user = mysqli_fetch_array($userQuery);
    $username = $user['username'];
    $profilePic = $user['profile_pic'];

    echo "
        <div class='reel'>
            <img src='$thumbnailUrl' alt='Thumbnail' onclick='playReel(\"$videoUrl\")' class='thumbnail'>
            <div class='reel-info'>
                <img src='$profilePic' alt='Profile Picture' class='profile-pic'>
                <div class='username'>$username</div>
                <div class='description'>$description</div>
            </div>
        </div>
    ";
}
?>

<!-- Modal to play reel -->
<div class="modal fade" id="reelModal" tabindex="-1" aria-labelledby="reelModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="reelModalLabel">Reel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <video id="reelVideo" controls class="w-100">
          <source src="" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      </div>
    </div>
  </div>
</div>

<script>
function playReel(videoUrl) {
    document.getElementById('reelVideo').src = videoUrl;
    var myModal = new bootstrap.Modal(document.getElementById('reelModal'));
    myModal.show();
}
</script>
