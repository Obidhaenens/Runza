<?php

// Constanten (connectie-instellingen lokae databank)

define('DB_HOST', 'sql308.infinityfree.com');
define('DB_USER', 'if0_40428500');
define('DB_PASS', 'HXcSMMihjYudvj');
define('DB_NAME', 'if0_40428500_contactrunza');




date_default_timezone_set('Europe/Brussels');

// Verbinding maken met de databank
try {
    $db = new PDO('mysql:host=' . DB_HOST .';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Verbindingsfout: ' .  $e->getMessage();
    exit;
}

// Opvragen van alle taken uit de tabel tasks
$stmt = $db->prepare('SELECT * FROM messages ORDER BY added_on DESC');
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);


?><!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berichten | Runza</title>
    <link href="https://unpkg.com/@csstools/normalize.css" rel="stylesheet" >
    <link rel="stylesheet" href="../css/basic.css">
</head>
<body>
    <header>
          <div class="container">
        <nav>
            <a href="../"><img src="../afbeeldingen/logo.png" alt="Runza logo"></a>
            <ul>
                <li><a href="../">Home</a></li>
                <li><a href="../leermeer/">leer meer</a></li>
                <li><a  href="../contact/">contact</a></li>
            </ul>
        </nav>
        </div>
    </header>
    <main class="container">
    <?php if (sizeof($items) > 0) { ?> 
   
        
<?php foreach ($items as $item) { ?>
    <div>
        
            <h1>Nieuw bericht</h1>
            <ul>
                <li>naam: <?php echo htmlentities($item['sender']); ?></li>
                <li>email: <?php echo htmlentities($item['mailadres']); ?></li>
                <li>boodschap: <?php echo htmlentities($item['message']); ?></li>
                <li>datum: <?php echo (new Datetime($item['added_on']))->format('d-m-Y H:i:s'); ?></li>
            </ul>
    </div>
    <?php } ?>


    <?php
    } else {
        echo '<p>Nog geen berichten ontvangen.</p>' . PHP_EOL;
    }
    ?>
    </main>
    <footer class="container">
        <hr>
        <p> &copy; 2025 Dhaenens Obi - Energietechnologie Odisee Hogeschool</p>
    </footer>
</body>