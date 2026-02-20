<?php
session_start();
$message = "";
try {
    $dsn = "mysql:host=localhost;dbname=flohmarkt;charset=utf8";
    $pdo = new PDO($dsn, 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            

}catch (PDOException $e) {
    echo $e->getMessage();
    die("Fehler beim Verbindungsaufbau!");
}

     //2. Schritt - Statement erstellen und ausführen
    $stmt = "SELECT kategorie, name, price, description, picture, erstellt_am FROM produkt ORDER BY erstellt_am DESC";
    $result = $pdo->query($stmt);

     if ($result->rowCount()>0) {
        //Für jeden Kunden eine E-Mail erstellen und abschicken
        while($row = $result->fetch(PDO::FETCH_ASSOC)){
            $kategorie = $row['kategorie'];
            $produkt = $row['name'];
            $preis = $row['price'];
            $beschreibung = $row['description'];
            $bild = $row['picture'];
            $date = $row['erstellt_am'];
            
            $message = $message . "$kategorie, $produkt, $preis €, $beschreibung, $bild, $date \n";
        }
            
    }

?>



<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>">

</head>
<body>
    <form action="" method="POST">
        <div class="container">
        <textarea name="liste"><?php echo $message ?></textarea>
        <br>
    
        <a href="upload.php" >Produkt anlegen</a>
        <br>

        <a href="eigene_produkte.php">Zu meinen Produkten</a>
        <br>

        <a href="logout.php">Zum Logout</a>
        <br>
    </div>
    </form>
    
    

</body>
</html>