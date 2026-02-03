

<?php
session_start();
require 'connection.php';


if (!isset($_SESSION['UserSID'])) {
    header("Location: index.php");
    exit();
}

$lid = $_SESSION['UserSID'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIBM</title>
    <link href="https://fonts.googleapis.com/css2?family=Arimo:wght@400;700&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    

    <style>
    
     body {
         font-family: "Poppins", sans-serif;
         background-image: url('panelimage/studentbg2.jpg'); 
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-position: center;
        background-repeat: no-repeat;
        background-size :cover;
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
               
                background-image: url('panelimage/adminbg2.jpg'); 
                background-size: cover; 
                background-position: center;
                background-repeat: no-repeat;
               
            }
        }
      
      .create-team {
          background-color: #fff;
          border-radius: 8px;
          background-color: rgba(255, 255, 255, 0.6);
          box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
          padding: 20px;
          max-width: 500px;
          width: 100%;
          margin: 20px;
        
      }
    .create-team{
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

        .button {
            
        font-weight: bold;
        margin-bottom: 1px;
        background-color: #003976;
        color: #FFFFFF;
        padding: 10px 20px; 
        border-radius: 25px;
        font-size: 1rem;
        text-decoration: none;
        background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
        display: inline-block; 
        }

    .h1{
        font-size: larger;
        font-weight: bold;
        margin-top: 5px;
        color: #003976;
        margin-left: 1px;
    }


</style>
</head>
<body>
    
<div class="create-team">
<h3>Create Team</h3>
<p>You have already created a team.</p>
<div class="button-container">
    <a class="button" href="studentpanel.php">Back to Profile</a>

</div>
</div>
</body>
</html>
