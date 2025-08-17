<?php
$name = $_POST['name'];
$visitor_email = $_POST[''];
$subject = $_POST['subject'];
$message = $_POST['message'];

$email_from = 'info@Yourwebsite.com';

$subject = 'New Form Submission';

    $email_body = "User Name: $name.\n".
                  "User Email: $visitor_email.\n".
                  "Subject: $subject.\n".
                  "User Message: $message.\n";


     $to = 'shivamchandravanshi695@gamil.com';
     
     $headers = "From: $email_from \r\n";


     $headers .= "Reply_To: $visitor_email \r\n";


     mail($To, $semail_subject, $email_body, $headers);


     header("Location: contact.html");

?>  