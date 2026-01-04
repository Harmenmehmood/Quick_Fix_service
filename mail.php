<?php

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $message = htmlspecialchars($_POST['message']);
    $model = htmlspecialchars($_POST['model']);
    $issue = htmlspecialchars($_POST['issue']);


    if (empty($name) || empty($email) || empty($model || empty($issue))) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host = 'mail.fixmobilesystem.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'info@fixmobilesystem.com';
        $mail->Password = '38W8zH!=4v{H';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        $mail->setFrom('info@fixmobilesystem.com', 'Quick Fix - FMS');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'New Quote Request - FMS (Fix Mobile System)';
        $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; background-color: #f4f8fb; margin: 0; padding: 0; }
                .email-container { width: 100%; max-width: 600px; margin: auto; padding: 20px; border-radius: 10px; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
                .header { background-color: #364574; padding: 20px; text-align: center; border-top-left-radius: 10px; border-top-right-radius: 10px; }
                .header img { max-width: 120px; margin-bottom: 10px; }
                .header h2 { color: #ffffff; font-size: 24px; margin: 5px 0; }
                .content { padding: 20px; }
                .content h3 { color: #364574; font-size: 20px; margin-bottom: 10px; }
                .content p { margin: 8px 0; font-size: 16px; line-height: 1.6; color: #555; }
                .highlight { color: #364574; font-weight: bold; }
                .footer { background-color: #7D88A2; padding: 15px; text-align: center; border-bottom-left-radius: 10px; border-bottom-right-radius: 10px; font-size: 13px; color: white; }
                .footer a { color: white; text-decoration: none; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='header'>
                    <img src='assets/images/logo-dark.png' alt='FMS Logo'>
                    <h2>Fix Mobile System</h2>
                </div>
                <div class='content'>
                    <h3>📋 Quote Request Details</h3>
                    <p><span class='highlight'>Name:</span> $name</p>
                    <p><span class='highlight'>Email:</span> $email</p>
                    <p><span class='highlight'>Phone:</span> $phone</p>
                    <p><span class='highlight'>Model:</span> $model</p>
                    <p><span class='highlight'>Issue:</span> $issue</p>
                    <p><span class='highlight'>Message:</span><br>$message</p>
                
                </div>
                <div class='footer'>
                    <p>Thank you for reaching out to FMS<br>We're here to help you fix your mobile issues.</p>
                    <p><a href='!#'>Visit our website</a> for more information.</p>
                </div>
            </div>
        </body>
        </html>";
        $mail->AltBody = "New Quote Request - FMS (Fix Mobile System)\n\nName: $name\nEmail: $email\nPhone: $phone\nMessage: $message\nModel: $model\nIssue: $issue";
        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Email sent successfully!']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Message could not be sent. Mailer Error: ' . $mail->ErrorInfo]);
    }
}
