<?php

/**
 * Main Code
 */

// initial values
$moduleAction = isset($_POST['moduleAction']) ? $_POST['moduleAction'] : '';
$name = isset($_POST['name']) ? (string)$_POST['name'] : '';
$pass = isset($_POST['pass']) ? (string)$_POST['pass'] : '';
$msgName = '';
$msgPass = '';

// form is sent: perform formchecking!
if ($moduleAction == 'processName') {

    $allOk = false;

    // name not empty
    if (trim($name) === 'admin') {
       
        $allOk = true;
    }
    if (trim($name) !== 'admin') {
        $msgName = 'geen acount gevonden in deze naam';
        $allOk = false;
    }
    if (trim($pass) === 'azerty') {
       
        $allOk = true;
    }
    if (trim($pass) !== 'azerty') {
        $msgPass = 'fout wachtwoord';
        $allOk = false;
    }

    // end of form check. If $allOk still is true, then the form was sent in correctly
    if ($allOk === true) {
        header('Location: mymessages.php');
        exit();
    }

}

?><!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Runza</title>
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
     <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <h1>Login</h1>
        <div>
            <label for="name">Naam</label>
            <input type="text" id="name" name="name" value="<?php echo htmlentities($name); ?>" class="input-text"/>
            <span class="message error"><?php echo $msgName; ?></span>
        </div>
        <div>
            <label for="pass">wachtwoord</label>
            <input type="password" id="pass" name="pass"  class="input-text"/>
            <span class="message error"><?php echo $msgPass; ?></span>
        </div>
        <input type="hidden" name="moduleAction" value="processName"/>
        <input type="submit" id="btnSubmit" name="btnSubmit" value="login"/>
    </form>
    </main>
<footer class="container">
        <p>&copy; 2025 Obi Dhaenens - energietechnologie</p>
    </footer>
</body>

</html>