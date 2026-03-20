<?php
session_start();
//Zielverzeichnis festlegen
$targetDir = "uploads/";
$message = "";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST'&& isset($_FILES['bild']) ){
    
    $error = $_FILES['bild']['error'];
    $produkt = $_POST['p_name'];
    $beschreibung = $_POST['info'];
    $preis = $_POST['price'];
    $kategorie = $_POST['category'];
    //Prüfen welcher Fehler aufgetreten ist
    if ( $error === UPLOAD_ERR_NO_FILE){
        echo "Keine neue Datei hochgeladen.";

    }else if ($error !== UPLOAD_ERR_OK){
        echo "Ein fehler ist beim Upload aufgetreten. Fehlercode: " . $error;

    }else{
        //Alles ok, Upload verarbeiten
        //1. Schritt
        $file = $_FILES['bild'];

        //2. Dateigröße prüfen (z.B. 2 MB => genau 1024 * 1024)
        if ($file['size'] > 5000000){ //$_FILES['bild']['size']
            die("Die hochgeladene Datei ist zu groß.");

        }

        //3. echte MIME-Typee überprüfen (SICHERHEIT!!!)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        $allowTypes = ['image/jpeg' , 'image/png'];

        if(!in_array($mimeType, $allowTypes)){
            die("Ungültiger Dateityp");
        }

        //4. Dateiendung ermitteln und neuen Namen generieren
        //verhindert das Überschreiben und Ausführen von bösen Skripten
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);   //Filtern der Dateiendung aus dem Dateinamen
        $newName = uniqid('upload_', true) . "." . $extension;     //Dateiname + . + Dateiendung
        $destination = $targetDir . $newName;

        //5. Datei vom temp-Ordner ins Zielverzeichnis verschieben
        //Datei unter temp. Namen im temp-Ordner des Servers suchen und im 
        //Target-Ordner am Server mit dem gewünschten Namen abspeichern
        if(move_uploaded_file($file['tmp_name'], $destination)){
            echo("<p>Datei-Upload erfolgreich ausgeführt.</p>");
        }else{
            echo "<p>Fehler beim verschieben der Datei.</p>";
        }

    }
    //Aufruf der Funktion zur Prüfung, ob  verbotene Worte
    //verwendet wurden.
    require_once("funktionen.php");
    if(enthaeltVerboteneWoerter($produkt) || enthaeltVerboteneWoerter($beschreibung)){
        die(" Fehler: Dein Inserat enthält Begriffe, die auf unserem Flohmarkt nicht erlaubt sind.");

    }else{
        require_once("db.php");
        $stmt = $pdo->prepare("INSERT INTO produkt (name, price, description, picture, kategorie, kid)  VALUE (:name, :price, :description, :picture, :kategorie, :kid) ");   
        $stmt->execute([
        'name' => $produkt,
        'price'=> $preis,
        'description'=>$beschreibung,
        'picture'=>$destination,
        'kategorie'=>$kategorie,
        'kid'=>$_SESSION['user_id']
        ]);

        header("Location: index.php");
    }
    

}




?>



<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">

        <h1>Produkt anlegen</h1>
       
            <form action="upload.php" method="post" enctype="multipart/form-data">
                <?php if ($message): ?><p><?= $message ?></p><?php endif; ?>


                <label for="p_name">Produkt Name</label>
                <input type="text" name="p_name" id="p_name" required>
                <br><br>

                <label for="info">Beschreibung</label>
                <textarea name="info" id="info"></textarea>
                <br><br>

                <label for="price">Preis (in Euro)</label>
                <input type="number" name="price" id="price" required>
                <br><br>

                <label for="category">Kategorie</label>
                <input type="text" name="category" id="category" required>
                <br><br>

                <label for = "bild">Bild hochladen:</label>
                <input type="file" name="bild" id="bild">
                <br><br>

            <div class="buttons">
                <input type="button" name="abb" id="abb" value="Abbrechen">
                <input type="submit" name="up" id="up" value="Datei Hochladen">
            </div>

            

            </form>
    </div>
    
    





</body>
</html>