<?php

// Show all errors (for educational purposes)
ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);

// Constanten (connectie-instellingen databank)
define('DB_HOST', 'sql308.infinityfree.com');
define('DB_USER', 'if0_40428500');
define('DB_PASS', 'HXcSMMihjYudvj');
define('DB_NAME', 'if0_40428500_contactrunza');


date_default_timezone_set('Europe/Brussels');

// Verbinding maken met de databank
try {
    $db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Verbindingsfout: ' . $e->getMessage();
    exit;
}

$name = isset($_POST['name']) ? (string)$_POST['name'] : '';
$message = isset($_POST['message']) ? (string)$_POST['message'] : '';
$email = isset($_POST['email']) ? (string)$_POST['email'] : '';
$msgName = '';
$msgMessage = '';
$msgEmail = '';

// form is sent: perform formchecking!
if (isset($_POST['btnSubmit'])) {

    $allOk = true;

    // name not empty
    if (trim($name) === '') {
        $msgName = 'Gelieve een naam in te voeren';
        $allOk = false;
    }
    if (trim($email) === '') {
        $msgEmail = 'Gelieve een email adres in te voeren';
        $allOk = false;
    }

    if (trim($message) === '') {
        $msgMessage = 'Gelieve een boodschap in te voeren';
        $allOk = false;
    }

    // end of form check. If $allOk still is true, then the form was sent in correctly
    if ($allOk) {
        // build & execute prepared statement
        $stmt = $db->prepare('INSERT INTO messages (sender, message, mailadres, added_on) VALUES (?, ?, ?, ?)');
        $stmt->execute(array($name, $message, $email, (new DateTime())->format('Y-m-d H:i:s')));

        // the query succeeded, redirect to this very same page
        if ($db->lastInsertId() !== 0) {
            header('Location: bedanktContact' );
            exit();
        } // the query failed
        else {
            echo 'Databankfout.';
            exit;
        }

    }

}

?><!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Runza</title>
    <link href="https://unpkg.com/@csstools/normalize.css" rel="stylesheet" >
    <link rel="stylesheet" href="../css/basic.css">
   <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
</head>
<body>
    <header>
          <div class="container">
        <nav>
            <a href="../"><img src="../afbeeldingen/logo.png" alt="Runza logo"></a>
            <ul>
                <li><a href="../">Home</a></li>
                <li><a href="../leermeer/">leer meer</a></li>
                <li><a class="aanwezig" href="../contact/">contact</a></li>
            </ul>
        </nav>
        </div>
    </header>
    <main class="container">


        <form action="sendmail.php" method="post">
            <h1>Nieuwsbrief</h1>
            <p>schrijf je hier in voor de nieuwsbrief</p>

            <div>
                <label for="naam">Naam</label>
                <input type="text" name="naam" id="naam" required>
            </div>

            <div>
                <label for="mail">Email adres</label>
                <input type="email" name="mail" id="mail" required>
            </div>

            <input type="submit" name="inschrijven" id='inschrijven' value="Inschrijven"/>

        </form>



    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <h1>Neem contact op</h1>
        <p class="message">Alle velden zijn verplicht, tenzij anders aangegeven.</p>

        <div>
            <label for="name">Jouw naam</label>
            <input type="text" id="name" name="name" value="<?php echo htmlentities($name); ?>" class="input-text"/>
            <span class="message error"><?php echo $msgName; ?></span>
        </div>
        
        <div>
            <label for="email">Email adres</label>
            <input type="email" id="email" name="email" value="<?php echo htmlentities($email); ?>" class="input-text"/>
            <span class="message error"><?php echo $msgEmail; ?></span>
        </div>

        <div>
            <label for="message">Boodschap</label>
            <textarea name="message" id="message" rows="5" cols="40"><?php echo htmlentities($message); ?></textarea>
            <span class="message error"><?php echo $msgMessage; ?></span>
        </div>

        <input type="submit" id="btnSubmit" name="btnSubmit" value="Verstuur"/>
    </form>

    <div id="map"></div>
    <script>
        var map = L.map('map').setView([51.05256, 3.72552], 11);

        L.tileLayer('https://api.maptiler.com/maps/streets-v4/{z}/{x}/{y}.png?key=RN363qJLdeggjgPe4UoX', {
            attribution: '<a href="https://www.maptiler.com/copyright/" target="_blank">&copy; MapTiler</a> <a href="https://www.openstreetmap.org/copyright" target="_blank">&copy; OpenStreetMap contributors</a>'
        }).addTo(map);
        var marker = L.marker([51.04105, 3.72675]).addTo(map);
    </script>
    
</main>
    <footer class="container">
        <p>&copy; 2025 Obi Dhaenens - energietechnologie <a href="./admin.php">admin</a></p>
    </footer>

</body>
</html>