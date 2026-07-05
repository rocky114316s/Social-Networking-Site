<?php
include("config/config.php");

$query = mysqli_query($con, "SELECT * FROM reels ORDER BY date_added DESC");

$reels = [];
while($row = mysqli_fetch_assoc($query)) {
    $reels[] = $row;
}

header('Content-Type: application/json');
echo json_encode($reels);
?>
