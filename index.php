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
    $stmt = "SELECT konto.email, produkt.pid, produkt.kategorie, produkt.name, produkt.price, produkt.description, produkt.picture, produkt.erstellt_am FROM produkt INNER JOIN konto on produkt.kid = konto.kid ORDER BY produkt.erstellt_am DESC";
    $result = $pdo->query($stmt);

    if ($result->rowCount()>0) {
        //Für jeden Kunden eine E-Mail erstellen und abschicken ?>
        <form action="" method="post">
        <div class="container">
            <table>
                <tr>
                    <th>Produkt</th>
                    <th>Preis</th>
                    <th>Beschreibung</th>
                    <th>Kategorie</th>
                    <th>Bild</th>
                    <th>Erstellungsdatum</th>
                </tr>

                <?php while($row = $result->fetch(PDO::FETCH_ASSOC)){ ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['price']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo htmlspecialchars($row['kategorie']); ?></td>
                    <td><?php echo "<img style='width: 20%; display: flex; justify-self: center'  src='" . htmlspecialchars($row['picture']) . "'>"; ?></td>
                    <td><?php echo htmlspecialchars($row['erstellt_am']); ?></td>
                    <td><button type="submit" name="bestellen" value="<?php echo $row['pid']; ?>">Bestellen</button></td>
                    <td><button type="submit" name="email" value="<?php echo $row['email']; ?>">E-Mail</button></td>
                </tr>
            <?php
        } ?>
        </table>
    <?php }

    if (isset($_POST['email'])) {
        $_SESSION['vk_email'] = $_POST['email'];

        header('Location: email.php');

        
    }
    
    if(isset($_POST['bestellen'])){
        $stmt2 = "INSERT INTO interessenten (kid, aid) VALUES (". $_SESSION['user_id'] .",". $_POST["bestellen"] .")";
        $result2 = $pdo->prepare($stmt2);
        $result2->execute();
    }
?>



<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home-Page</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>">

</head>
<body>
    <form action="" method="POST">
        
        <br>
    
        <a href="upload.php" >Produkt anlegen</a>
        <br>

        <a href="eigene_produkte.php">Zu meinen Produkten</a>
        <br>

        <a href="logout.php">Zum Logout</a>
        <br>
    </form>
    
    

</body>
</html>