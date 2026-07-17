<?php

session_start();
require 'dbcon.php';
include 'user-set.php';
include 'crypting_id.php';

$name = isset($_POST["name"]) ? $_POST['name'] : false;
$email = isset($_POST["email"]) ? $_POST['email'] : false;
$subject = isset($_POST["subject"]) ? $_POST['subject'] : false;
$message = isset($_POST["message"]) ? $_POST['message'] : false;
$user_id = isset($_POST["user_id"]) ? decryptId($_POST['user_id'], $saltKey)  : false;
$zlecenie_target = isset($_POST["zlecenie_id"]) ? decryptId($_POST['zlecenie_id'], $saltKey)  : false;
$zlecenie_id = isset($_POST["zlecenie_id"]) ? $_POST["zlecenie_id"]  : false;

// pobranie maila zleceniodawcy
$stmt = $con->prepare("
    SELECT u.email
    FROM zlecenia z
    JOIN users u ON z.user_id = u.id
    WHERE z.id = ?
");
$stmt->bind_param("i", $zlecenie_target);
$stmt->execute();
$stmt->bind_result($email_target);
$stmt->fetch();
$stmt->close();

// link do docelowego ogłoszenia
$link = "woozlecenia.pl/order.php?id=". $zlecenie_id;


if (!$name || !$email || !$subject || !$message || !$user_id) {
  header("Location: sent-failed.php");
  exit(0);
}

require "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

$mail = new PHPMailer(true);

// $mail->SMTPDebug = SMTP::DEBUG_SERVER;

$mail->isSMTP();
$mail->SMTPAuth = true;

$mail->CharSet = 'UTF-8';

$mail->Host = 's32.cyber-folks.pl';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;   
$mail->Port = 587;

$mail->Username = 'majstry@woozlecenia.pl';
$mail->Password = 'FLGDhyu8-1.-rPIZ';

$mail->setFrom('majstry@woozlecenia.pl', 'WooZlecenia');
// $mail->addAddress('coding4747@gmail.com');
$mail->addAddress($email_target); //<-- email zleceniodawcy

$message_html = "
                Użytkownik o imieniu: $name <br>
                i adresie email: $email <br>
                Przesyła wiadomość o treści: $message <br>
                To wiadomość wysłana ze strony woozlecenia.pl na odpowiedź na twoje ogłoszenie: $link";

$mail->Subject = $subject;
$mail->isHTML(true);
$mail->Body = $message_html;

$mail->send();

// update message_counter
$stmt = $con->prepare("UPDATE users SET message_counter = message_counter + 1 WHERE id = ?");
$stmt->execute([$user_id]);

$stmt = $con->prepare("UPDATE zlecenia SET messages_received = messages_received + 1 WHERE id = ?");
$stmt->execute([$zlecenie_target]);

header("Location: sent.php");
exit(0);