<?php
session_start();
require 'connection.php';


if (!isset($_SESSION['UserSID']) || !isset($_SESSION['UserTable'])) {
    header("Location: login.php");
    exit();
}

$studentID = $_SESSION['UserSID'];
$table = $_SESSION['UserTable'];

$query_delete = "DELETE FROM notifications WHERE created_at < NOW() - INTERVAL 7 DAY";
mysqli_query($connection, $query_delete);

$query_messages = "SELECT * FROM notifications WHERE BatchID='$table'";
$result_messages = mysqli_query($connection, $query_messages);



mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIBM</title>
    <style>
        body {
            
           
            padding: 0;
            margin: 0;
            font-weight: bold;
            font-family: "Poppins", sans-serif;
            background-image: url('panelimage/studentbg2.jpg'); 
            background-size: cover;
             background-position: center;
             background-repeat: no-repeat;
             background-attachment: fixed;
        }

        @media only screen and (max-width: 768px) {
            body {
               
                background-image: url('panelimage/studentbg2.jpg');
                background-size: cover; 
                background-position: center;
                background-repeat: no-repeat;
              
            }
        }
        
       
        @media only screen and (max-width: 480px) {
            body {
               
                background-image: url('panelimage/studentbg2.jpg'); 
                background-size: cover; 
                background-position: center;
                background-repeat: no-repeat;
               
            }
        }
        h2 {
            text-align: center;
            color: black;
            margin-top: 20px;
            font-size: 2rem;
            margin-top: 150px;
        }
        .notifications-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            margin-top: 40px;
        }
        .notification {
          
            border-left: 5px solid #007BFF;
            padding: 15px 20px;
            margin: 10px 0;
            width: 100%;
            max-width: 600px;
            background-color: rgba(255, 255, 255, 0.7);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
            border-radius: 5px;
            transition: transform 0.3s ease;
        }

        .notification {
                  animation: fadeIn 1s ease-in-out;
              }
      
              
                
                @keyframes fadeIn {
                    from {
                        opacity: 0;
                        transform: translateY(-10px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
                
                
                
                @keyframes slideIn {
                    from {
                        opacity: 0;
                        transform: translateX(-20px);
                    }
                    to {
                        opacity: 1;
                        transform: translateX(0);
                    }
                  }
        .notification:hover {
            transform: translateY(-5px);
        }
        p {
            color: #555;
            margin: 0;
            font-size: 1.1rem;
        }
        a {
            display: block;
            text-align: center;
            margin: 20px 0;
            color: #007BFF;
            text-decoration: none;
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }
        a:hover {
            background-color: #00486a;
        }

       
        .button {
        font-weight: bold;
        margin-bottom: 50px;
        background-color: #003976;
        color: #FFFFFF;
        padding: 15px 20px; 
        border-radius: 25px;
        font-size: 1rem;
        text-decoration: none;
        background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
        transition: background-color 0.3s ease;
        display: inline-block; 
        }

      .button:hover{

        background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
      }
    
      .button-container {
        text-align: center; 
        margin: 20px 0; 
       }

        @media (max-width: 600px) {
            h2 {
                font-size: 1.5rem;
                margin-top: 15px;
            }
            .notification {
                padding: 10px 15px;
                width: 90%;
            }
            p {
                font-size: 1rem;
            }
            a {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <h2>Notifications</h2>
    <div class="notifications-container">
        <?php while ($row_message = mysqli_fetch_assoc($result_messages)) { ?>
            <div class="notification">
                <p><strong>Message:</strong> <?php echo htmlspecialchars($row_message['message']); ?></p>
            </div>
        <?php } ?>
       
    </div>

    <div class="button-container">
    <a class="button" href="studentpanel.php">Back to Profile</a>
</div>
</body>
</html>
