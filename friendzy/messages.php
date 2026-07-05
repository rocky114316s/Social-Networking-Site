<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <link rel="sortcut icon" type="image/icon" href="assests/images/logo.png">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-SomeIntegrityHash" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
      .btn-send:hover{
        color: seagreen;

      }
     

    </style>
  </head>
  <body>
    <?php 
      include("includes/header.php");echo "<br><br>";
      $message_obj = new Message($con, $userLoggedIn);

      if(isset($_GET['u'])) {
        $user_to = $_GET['u'];
      } else {
        $user_to = $message_obj->getMostRecentUser();
        if($user_to == false) {
          $user_to = 'new';
        }
      }

      if($user_to != "new") {
        $user_to_obj = new User($con, $user_to);
      }

      if(isset($_POST['post_message'])) {
        if(isset($_POST['message_body'])) {
          $body = mysqli_real_escape_string($con, $_POST['message_body']);
          $date = date("Y-m-d H:i:s");
          $message_obj->sendMessage($user_to, $body, $date);
        }
      }
    ?>
   <div class="container">
      <div class="row">
        <div class="col-4">
          <div class="profile_details column" id="conversations" style="padding: 30px;">
            <h5 class='you-and-h5'>Conversations</h5>
            <div class="loaded_conversations">
              <?php echo $message_obj->getConvos(); ?>
            </div>
            <br>
            <a href="messages.php?u=new">Send a new message</a>
            <br>
          </div>
        </div>
        <div class="col-8">
          <div class="main_column column" style="padding: 40px;">
            <?php
              if($user_to != "new") {
                echo "<h5 class='you-and-h5'>You and <a href='$user_to'>" . $user_to_obj->getFirstAndLastName() . "</a></h5>";
                echo "<div class='loaded_messages' id='scroll_messages'>";
                echo $message_obj->getMessages($user_to);
                echo "</div>";
              } else {
                echo "<h5>New Message</h5>";
              }
            ?>
            <div class="message_post">
              <form action="" method="POST">
                <?php
                  if($user_to == "new") {
                    echo "Select the friend you want to message<br>";
                    ?>
                    To: <input type='text' onkeyup='getUsers(this.value, "<?php echo $userLoggedIn; ?>")' name='q' placeholder='Name' autocomplete='off' id='search_text_input'>
                    <?php
                    echo "<div class='results'></div>";
                  } else {
                   echo "<div class='message_post'>
  <form action='' method='POST'>
    <div class='message_box'>
      <textarea name='message_body' class='message_textarea' id='message_textarea' placeholder='Write your message (100 characters limit)' maxlength='100'></textarea>
      <button name='post_message' class='btn-send' id='message_submit' type='submit'>
        <i class='fas fa-paper-plane' style='font-size:21px'></i>
      </button>
    </div>
  </form>
</div>";    }
                ?>
              </form>
            </div>
            <script>
              var div = document.getElementById("scroll_messages");
              div.scrollTop = div.scrollHeight;
            </script>
          </div>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
