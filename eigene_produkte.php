<?php
session_start();
$message = "";
 
if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
}
 
if (isset($_POST['zurueck'])) {
    header ('Location: index.php');
    die();
}
 
require_once('db.php');
$stmt = "SELECT pid, kategorie, name, price, description, picture, erstellt_am FROM produkt where kid = :kid";
$result = $pdo->prepare($stmt);
$result->bindParam(':kid', $_SESSION['user_id']);
$result->execute();
 
if (isset($_POST['bearbeiten'])) {
    $_SESSION['pid'] = $_POST['bearbeiten'];
    header('location: produkt_bearbeiten.php');
    die();
}
 
?>
 
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eigene Produkte</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>">
 
</head>
<body>
    <form action="" method="post">
        <div class="container">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Produkt</th>
                    <th>Preis</th>
                    <th>Beschreibung</th>
                    <th>Kategorie</th>
                    <th>Bild</th>
                    <th>Erstellungsdatum</th>
                </tr>
                <?php while ($row = $result->fetch()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['pid']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['price']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td><?php echo htmlspecialchars($row['kategorie']); ?></td>
                        <td><?php echo htmlspecialchars($row['picture']); ?></td>
                        <td><?php echo htmlspecialchars($row['erstellt_am']); ?></td>
                        <td><button type="submit" name="bearbeiten" value="<?php echo $row['pid']; ?>">Bearbeiten</button></td>

                        <td><select name="int" id="int" readonly>
                        <?php
                        $stmt2 = "SELECT kid FROM interessenten WHERE aid = '". $row["pid"] ."' GROUP BY kid";
                        $counter = 0;
                        foreach($pdo->query($stmt2) as $interessent){
                            $stmt3 = "SELECT kid, vorname, nachname FROM konto WHERE kid = '". $interessent["kid"] ."'";
                            foreach($pdo->query($stmt3) as $konto){
                                echo "<option value='int'>". $konto['vorname'] . " " . $konto['nachname'] . " - User: ". $konto['kid'] ."</option>";
                                $counter++;
                            }
                        }

                        if($counter == 0){
                            echo "<option value='int'>Noch keine Interessenten</option>";
                        }
                        ?> 
                        </select></td>
                    </tr>
                <?php endwhile;?>
            </table>
 
            <div class="button">
                <input type="submit" name="zurueck" id="zurueck" value="Zurück zum Shop">
            </div>
        </div>
    </form>
</body>
</html>