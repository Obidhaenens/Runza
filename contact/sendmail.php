<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if(isset($_POST['inschrijven'])){

$naam = $_POST['naam'];
$email = $_POST['mail'];

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
   
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->Username   = 'runza.coworking@gmail.com';                     //SMTP username
    $mail->Password   = 'igmwiwqisqhupfay';                               //SMTP password
   
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
    $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('runza.coworking@gmail.com', 'Nieuwsbrief Runza');
    $mail->addAddress( $email , 'Joe User');     //Add a recipient




    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Nieuwsbrief';
    $mail->Body    = '<h1>bedankt '.$naam.' je bent nu ingeschreven voor de nieuwsbrief </h1>';


    $mail->send();
   header('Location: bedanktNieuws');
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
}
else{
    header('Location: index.php');
    exit(0);
}
?>