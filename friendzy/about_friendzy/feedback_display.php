<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Feedback Display</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .container {
            margin-top: 50px;
            max-width: 800px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .feedback-card {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fdfdfd;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .feedback-card:hover {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .feedback-header {
            font-weight: bold;
            color: #007bff;
            margin-bottom: 8px;
        }

        .feedback-message {
            font-size: 16px;
            color: #555;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>User Feedback</h2>

    <?php
ob_start();
session_start();

$timezone = date_default_timezone_set("Asia/Kolkata");

$con = mysqli_connect("localhost","root","","friendzy");
if(mysqli_connect_errno())
{
    echo "failed to connect".mysqli_connect_errno();
}

    // Check connection
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Fetch feedback from the table
    $query = "SELECT * FROM feedback ORDER BY id DESC";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        // Output data for each feedback entry
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='feedback-card'>";
            echo "<div class='feedback-header'>" . htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['email']) . ")</div>";
            echo "<div class='feedback-message'>" . nl2br(htmlspecialchars($row['feedback'])) . "</div>";
            echo "</div>";
        }
    } else {
        echo "<p>No feedback available at the moment.</p>";
    }

    // Close connection
    mysqli_close($con);
    ?>
</div>

</body>
</html>
