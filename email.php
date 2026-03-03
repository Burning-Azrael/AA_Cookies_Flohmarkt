<?php
session_start();
$message = "";

$sender = $_SESSION['email'];
$empfaenger = $_SESSION['vk_email'];

if (isset($_POST['bestellen'])){
    $betreff = $_POST['betreff'];
    $inhalt = $_POST['inhalt'];
    mail($empfaenger, $betreff, $inhalt, "From: $sender");
    

    

    

}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">

    <label for="betreff">Betreff</label>
    <input type="text" name="betreff" id="betreff">
    <br><br>

    <label for="inhalt"></label>
    <textarea name="inhalt" id="inhalt" cols="30" rows="10"></textarea>
    <br><br>

    <button type="submit" name="bestellen" id="bestellen">Bestellen und E-Mail verschicken?</button>

        

    </form>
</body>
</html>