<?php
require 'inc/backend.inc.php';
$mail = new PHPMailer();
$mail->setFrom('boubacar98@hotmail.com', 'Boubacar');
$mail->addAddress('kwashi.production@gmail.com', 'B. Mandiang');
$mail->Subject  = 'TEst';
$mail->isHTML(true);
$mail->Body = '
    <b>Test</b>
';
$mail->send();
print "ok";

// if(!$mail->send()) {
//   $result = 'Erreur, ré-essayez.';
//   $result = 'Erreur: ' . $mail->ErrorInfo;
// } else {
// print "ok";
// }
