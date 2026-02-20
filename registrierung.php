<?php
$message = '';

//prüfen ob Button geklickt und Daten vorhanden sind
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email']);
    $password = $_POST['pass'];
    $vorname = trim($_POST['vn']);
    $nachname = trim($_POST['nn']);
    $klasse = $_POST['kl'];
    $passwordBest = $_POST['best'];

    //serverseitige validierung
    if(!empty($email) && !empty($password) && !empty($vorname) && !empty($nachname) && !empty($klasse)){
        if($password == $passwordBest){
            //1. Password hashen
            //PASSWORD_DEFAULT nutzt den akutell stärksten Algoritmus der PHP-Version
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            //2. In der DB speichern
            require_once('db.php');
            try{
                $sql = "INSERT INTO konto (vorname, nachname, email, klasse, passwort) VALUES (:vorname, :nachname, :email, :klasse, :passwort) ";
                $stmt = $pdo->prepare($sql);

                if ($stmt->execute(['vorname' =>$vorname, 'nachname' => $nachname , 'klasse' =>$klasse , 'email' => $email, 'passwort' => $passwordHash])){
                    ///$message = "Registrierung erfolgreich! <a href=\"login.php\">Zum Login</a>";
                    header("Location: login.php");
                }

            }catch(PDOException $e){
                if ($e->getCode() == 23000){ //Code für duplicated Entry
                    $message = "Email ist bereits im System!";
                }else{
                    $message = "Es ist ein Fehler beim Registrieren aufgetreten. Bitte versuche es erneut.";
                }
            }
       
        }else{
            $message = "Keine Übereinstimmung bei den Passwörtern!";
        }
        
    }
}
?>



<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrierung</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="logo">
            <img src="logo.png" alt="Logo">
        </div>

        <h1>Registrierung</h1>
        <?php if ($message): ?><p><?= $message ?></p><?php endif; ?>

        <form action="" method="post">
            <label name="vn">Vorname:</label>
            <input type="text" name="vn" id="vn" required>
            <br><br>

            <label name="nn">Nachname:</label>
            <input type="text" name="nn" id="nn" required>
            <br><br>

            <label name="kl">Klasse:</label>
            <select name=" kl">
                <option name="kl" id="1" value="1" selected>1.Klasse</option>
                <option name="kl" id="2" value="2">2.Klasse</option>
                <option name="kl" id="3" value="3">3.Klasse</option>
                <option name="kl" id="4" value="4">4.Klasse</option>
                <option name="kl" id="5" value="5">5.Klasse</option>
            </select>
            <br><br>

            <label name="email">E-Mail:</label>
            <input type="email" name="email" id="email" required>
            <br><br>

            <label name="pass">Password:</label>
            <input type="password" name="pass" id="pass" required>
            <br><br>

            <label name="best">Password bestätigen:</label>
            <input type="password" name="best" id="best" required>
            <br><br>

            <div class="buttons">
                <input type="button" name="abb" id="abb" value="Abbrechen">
                <input type="submit" name="reg" id="reg" value="Registrierung">
            </div>
        </form>

    </div>
</body>

</html>