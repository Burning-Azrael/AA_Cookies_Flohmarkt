<?php
//Session starten
session_start();

$message = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
    $email = trim($_POST['email']);
    $password = $_POST['pass']; //keine Funktionen wie trim oder htmlspecialchar anwenden,
                                //um das Passwort nicht zu verändern.
    require_once('db.php');
    //1. User aus der DB holen
    //WICHTIG: wir holen nur die notwendigen Daten (Spalten) aus der Tabelle!
    $stmt = $pdo->prepare("SELECT kid, vorname, nachname, klasse, email, passwort FROM konto WHERE email = :email");   
    $stmt->execute(['email' => $email]);
    //Da das SELECT Daten zurückliefert, müssen wir diese Daten in einem Array entgegennehmen.
    $user = $stmt->fetch(); //Der gewünschte Datensatz des "eingeloggten" Users wird zurückgegeben.
    
    //2. Passwort überprüfen
    if($user && password_verify($password, $user['passwort'])){
        //User darf sich einloggen - Passwort und Email stimmen

        //SICHERIHEITS-UPDATE
        //Prüfen, ob der Hash veraltet ist (wenn ja, erneuern und in der DB speichern)
        if(password_needs_rehash($user['passwort'], PASSWORD_DEFAULT)){

            //neuen Hash generieren
            $newHash = password_hash($password, PASSWORD_DEFAULT);

            //neuen Hash in die DB speichern
            $updateStmt = $pdo->prepare("UPDATE konto SET passwort WHERE kid = :kid");
            $updateStmt->execute([
                'password' => $newHash,
                'kid' => $user['kid']
            ]);

        }

        //Session setzen (Schutz vor Session Fixation)
        session_regenerate_id(true);

        //Die Session mit Daten befüllen
        $_SESSION['user_id'] = $user['kid'];
        $_SESSION['vorname'] = $user['vorname'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['klasse'] = $user['klasse'];
        $_SESSION['nachname'] = $user['nachname'];

        $message = "Erfolgreich eingeloggt! Hallo " . htmlspecialchars($user['vorname']) . "!";
        header("location: index.php");
    

    }else{

    }
}





?>


<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="logo">
            <img src="logo.png" alt="Logo">
        </div>

        <h1>Login</h1>
        <?php if ($message): ?><p><?= $message ?></p><?php endif; ?>

        <form action="" method="post">
            <label name="email">E-Mail:</label>
            <input type="email" name="email" id="email" required>
            <br><br>

            <label name="pass">Password:</label>
            <input type="password" name="pass" id="pass" required>
            <br><br>

            <div class="buttons">
                <input type="button" name="abbrechen" id="abbrechen" value="Abbrechen">
                <input type="button" name="registrieren" id="registrieren" value="Registrieren">
                <input type="submit" name="anmelden" id="anmelden" value="Anmelden">
            </div>

            
        </form>

    </div>

</body>

</html>