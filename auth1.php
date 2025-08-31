<?php 
session_start();
include("connection.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require 'vendor/autoload.php';

function send_mail($email)
{
    try
    {

    $mail = new PHPMailer(true);
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = getenv('SMTP_HOST');                    //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = getenv('SMTP_USER');                //SMTP username
    $mail->Password   = getenv('SMTP_PASS');                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption 587
    $mail->Port       = getenv('SMTP_PORT');
    
    $mail->setFrom(getenv('SMTP_USER'), 'ExpoMetrix');
    $mail->addAddress($email);     
    
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Registration Information';
    // $mail->Body    = 'Verification cod ' . $verify_code;
    $mail->Body    = 'You Have Successfully Registered In The ExpoMetrix Website';
    $mail->send();
    }
    catch(Exception $e)
    {
        echo "Error :-" . $e;
    }
}

if (isset($_POST['register'])) 
{

    $username = $_POST['username'];
   
    $pass = $_POST['password'];
   
   
    
    $checkSql = "SELECT * FROM admin WHERE Admin_Name='$username' AND password='$email'";
    $result = $conn->query($checkSql);

    if ($result->num_rows > 0) {
        $_SESSION['error'] = "Username or email already exists!";
        header("Location: loginadmin.php");
        exit();
    } else {
        $sql = "INSERT INTO admin (Admin_Name,password) VALUES ('$username', '$pass')";
        if ($conn->query($sql)) {
            send_mail($email);
            header("Location: loginadmin.php?toggle=login");
            exit();
        } else {
            $_SESSION['error'] = "Registration failed: " . $conn->error;
            header("Location: loginadmin.php");
            exit();
        }
    }

}
    
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    
        $sql = "SELECT * FROM admin WHERE Admin_Name='$username' AND password='$password'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['username'] = $username;
            $_SESSION['password'] = $password; 
            
            header("Location: admin.php");
            exit();
        }
    

    $_SESSION['error'] = "Invalid username or password!";
    header("Location: loginadmin.php");
    exit();
}
?>