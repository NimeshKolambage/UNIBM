<?php


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once "./connection.php";
require_once "./vendor/autoload.php";

session_start();



function sendOtp($email, $otp)
{
    $mail = new PHPMailer(true);
    try {
      
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; 
        $mail->SMTPAuth = true; 
        $mail->Username = 'unibm00@gmail.com'; 
        $mail->Password = 'wexf qcgu attx gkqc';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587; 

        
        $mail->setFrom('noreply@gmail.com', 'UNIBM OTP');
        $mail->addAddress($email); 

        
        $mail->isHTML(true);
        $mail->Subject = "Your OTP Code";
        $mail->Body = "Your OTP code is: <b>$otp</b>";

        $mail->send();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

//  Send OTP
if (isset($_POST['btnSendOtp'])) {
    $username = $_POST['username'];

    
    $stmt = $connection->prepare("SELECT Email FROM lecture WHERE LID=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $resultEmail = $stmt->get_result();

    
    if ($resultEmail->num_rows > 0) {
        $rowEmail = $resultEmail->fetch_assoc();
        $email = $rowEmail['Email'];

        $otp = rand(100000, 999999); 

        
        $_SESSION['otp'] = $otp;
        $_SESSION['email'] = $email;
        $_SESSION['otp_expiry'] = time() + 300;

      
        sendOtp($email, $otp);
        echo "<script>alert('OTP sent to your email. Please check your inbox.')</script>";
    } else {

      
        $querygettable = "SELECT BID FROM batch";
        $resultname = mysqli_query($connection, $querygettable);
        $bidArray = [];

        if ($resultname) {
            while ($rowname = mysqli_fetch_assoc($resultname)) {
                $bidArray[] = $rowname['BID'];
            }
        }

       

        foreach ($bidArray as $bid) {
            $table = $bid; 
            $stmt = $connection->prepare("SELECT Email FROM $table WHERE SID=?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $resultEmail = $stmt->get_result();

            if ($resultEmail->num_rows > 0) {
                $rowEmail = $resultEmail->fetch_assoc();
                $email = $rowEmail['Email'];

                $otp = rand(100000, 999999); 

                
                $_SESSION['otp'] = $otp;
                $_SESSION['email'] = $email;
                $_SESSION['otp_expiry'] = time() + 300;

               
                sendOtp($email, $otp);
                echo "<script>alert('OTP sent to your email. Please check your inbox.')</script>";
                break;
            }
        }

      
        if (!isset($email)) {
            echo "<script>alert('Username not found.')</script>";
        }
    }

    $stmt->close();
}
// Verify otp and reset password
if (isset($_POST['btnResetPassword'])) {
    if (isset($_POST['otp']) && isset($_POST['newPassword'])) {
        $enteredOtp = $_POST['otp'];
        $newPassword = $_POST['newPassword'];
        $currentTime = time();

        
        if (isset($_SESSION['otp']) && $enteredOtp == $_SESSION['otp']) {
            if ($currentTime < $_SESSION['otp_expiry']) {
                $email = $_SESSION['email'];
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                
                $stmtLecturer = $connection->prepare("UPDATE lecture SET Password=? WHERE Email=?");
                $stmtLecturer->bind_param("ss", $hashedPassword, $email);
                $stmtLecturer->execute();
                $stmtLecturer->close();

                
                $updated = false;
                $querygettable = "SELECT BID FROM batch";
                $resultname = mysqli_query($connection, $querygettable);
                $bidArray = [];

                if ($resultname) {
                    while ($rowname = mysqli_fetch_assoc($resultname)) {
                        $bidArray[] = $rowname['BID'];
                    }
                }

                foreach ($bidArray as $bid) {
                    $table = $bid;
                    $stmtUpdate = $connection->prepare("UPDATE $table SET Password=? WHERE Email=?");
                    $stmtUpdate->bind_param("ss", $hashedPassword, $email);
                    if ($stmtUpdate->execute()) {
                        $updated = true;
                    }
                }

             
                if ($updated) {
                    echo "<script>alert('Password reset successfully.')</script>";
                    unset($_SESSION['otp']);
                    unset($_SESSION['email']);
                    unset($_SESSION['otp_expiry']); header("Location:./Login.php");
                   
                } else {
                    echo "<script>alert('Invalid OTP or OTP has expired.')</script>";
                }
            } else {
                echo "<script>alert('Invalid OTP or OTP has expired.')</script>";
            }
        } else {
            echo "<script>alert('Invalid OTP or OTP has expired.')</script>";
        }
    }
}


mysqli_close($connection);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UNIBM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-image: url('panelimage/reset.jpg'); 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-position: center;
             background-repeat: no-repeat;
             background-size:cover; 
        }

        @media only screen and (max-width: 768px) {
            body {
               
                background-image: url('panelimage/reset.jpg');
                background-size: cover; 
                background-position: center;
                background-repeat: no-repeat;
              
            }
        }
        
       
        @media only screen and (max-width: 480px) {
            body {
               
                background-image: url('panelimage/reset.jpg'); 
                background-size: cover; 
                background-position: center;
                background-repeat: no-repeat;
               
            }
        }
        .form-container {
           
            padding: 25px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.7);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
            width: 310px;
        }
        h2 {
            margin-bottom: 15px;
            font-size: 1.5em;
            text-align: center;
        }
        input[type="text"], input[type="password"] {
           
            padding: 10px;
            width: 95%;
            margin: 10px auto;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom:20px;
          

        }
        button:hover{
            background: linear-gradient(45deg, #066c99 0%, #002a5a 100%);
            transform: scale(1.05);
        }
        .icon {
            margin-right: 8px; 
        }
      
        .form-group {
            margin-bottom: 15px;
        }

        .but{
            text-decoration: none;
            color: white;

        }
    </style>
</head>
<body>

<div class="form-container">
    <form method="post">
        <h2>Reset Password</h2>
        <div class="form-group">
            <input type="text" name="username" placeholder="Enter your username" required>
        </div>
        <button type="submit" name="btnSendOtp"> <i class="fas fa-envelope icon"></i>Send OTP</button>
    </form>

    <form method="post" style="margin-top: 20px;">
        <div class="form-group">
            <input type="text" name="otp" placeholder="Enter OTP" required>
        </div>
        <div class="form-group">
            <input type="password" name="newPassword" placeholder="Enter new password" required>
        </div>
        <button type="submit" name="btnResetPassword">Reset Password</button>
        <button><a href="Login.php" class="but">Return Login <a></button>
    </form>

</div>

</body>
</html>

