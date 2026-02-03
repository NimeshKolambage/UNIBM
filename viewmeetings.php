<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['UserSID']) || !isset($_SESSION['UserTable'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['UserSID'];


$query = "SELECT zoom_link FROM zoom WHERE LEAID='$id'";
$result = mysqli_query($connection, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $zoomLink = $row['zoom_link'];
} else {
    $zoomLink = null;
}

mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UNIBM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-image: url('panelimage/studentbg2.jpg'); 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
            margin: 0;
            background-position: center;
            background-repeat: no-repeat;
            background-size:cover; 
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
        h2 {
            color: #0078ff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .zoom-icon {
            margin-right: 10px;
            color: #0078ff; 
        }

        .join-meeting-button {
             display: inline-block;
             padding: 15px 30px;
             font-size: 18px;
             color: #fff;
             background-color: #28a745;
             border: none;
             border-radius: 5px;
             text-decoration: none;
             transition: background-color 0.3s ease;
             margin :30px;
         }
         
         .join-meeting-button:hover {
             background-color: #218838;
         }
         
         .join-meeting-button:active {
             background-color: #1e7e34;
         }
         
                 .button {
                 font-weight: bold;
                 margin-bottom: 50px;
                 background-color: #003976;
                 color: #FFFFFF;
                 background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
                 padding: 15px 20px; 
                 border-radius: 25px;
                 font-size: 1rem;
                 text-decoration: none;
                 
                 display: inline-block; 
                 }
                 .button:hover{
                     background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
                 }
 </style>
 </head>
<body>

     <h2>
     <i class="fas fa-video zoom-icon"></i>
        ZOOM Meeting
    </h2>
    <?php if ($zoomLink): ?>
        <a href="<?php echo htmlspecialchars($zoomLink); ?>" target="_blank" class="join-meeting-button">Join Meeting</a>
      
    <?php else: ?>
        <p>No Zoom meeting link found.</p>
    <?php endif; ?>
    <br>
    <a class="button" href="studentpanel.php">Back to Panel</a>
</body>
</html>
