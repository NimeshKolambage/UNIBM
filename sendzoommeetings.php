<?php
session_start();
require 'connection.php';


if (!isset($_SESSION['UserLID'])) {
    header("Location: login.php");
    exit();
}

$lecturerID = $_SESSION['UserLID'];


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $leaderID = $_POST['LeaderID'];
    $zoomLink = $_POST['zoom_link'];

    $leaderID = mysqli_real_escape_string($connection, $leaderID);
    $zoomLink = mysqli_real_escape_string($connection, $zoomLink);

    $querydelete = "DELETE  FROM zoom WHERE LID='$lecturerID' AND LEAID='$leaderID'";
    mysqli_query($connection,$querydelete);


    $query_max_id = "SELECT MAX(CAST(SUBSTRING(ZID, 2) AS UNSIGNED)) AS max_id FROM zoom WHERE ZID LIKE 'Z%'";
    $result = mysqli_query($connection, $query_max_id);
    $row = mysqli_fetch_assoc($result);
    $max_id = $row['max_id'];

    $next_id = $max_id === null ? 'Z001' : 'Z' . str_pad($max_id + 1, 3, '0', STR_PAD_LEFT);

    $query = "INSERT INTO zoom (ZID, LID, LEAID, zoom_link) VALUES ('$next_id', '$lecturerID', '$leaderID', '$zoomLink')";
    if (mysqli_query($connection, $query)) {
     
    $_SESSION['message_sent'] = true;
    echo '<script>showSuccessMessage();</script>';
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}


$query_leaders = "SELECT DISTINCT t.LEAID FROM team t WHERE t.LID = '$lecturerID'";
$result_leaders = mysqli_query($connection, $query_leaders);
$leaders = [];
while ($row = mysqli_fetch_assoc($result_leaders)) {
    $leaders[] = $row;
}

mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Arimo:wght@400;700&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>UNIBM</title>
    
    <style>
       
       body {
    background-image: url('panelimage/lectuerbg.jpg');
    margin: 0;
    height: 100vh;
    font-family: "Poppins", sans-serif;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    display: flex;
    align-items: center; 
    justify-content: center; 
}

      @media only screen and (max-width: 768px) {
          body {
             
              background-image: url('panelimage/lectuerbg.jpg');
              background-size: cover; 
              background-position: center;
              background-repeat: no-repeat;
            
          }
      }
      
     
      @media only screen and (max-width: 480px) {
          body {
             
              background-image: url('panelimage/lectuerbg.jpg'); 
              background-size: cover; 
              background-position: center;
              background-repeat: no-repeat;
             
          }
      }


      .NavbarItems {
           
           display: flex;
           justify-content: space-between;
           align-items: center;
           padding: 0 18px;
           background-color: rgba(255, 255, 255, 0.7);
           box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
           width: 95%;
           height: 80px;
           border-radius: 13px;
           position: fixed;
           top: 20px;
           left: 50%;
           transform: translate(-50%);
           z-index: 1000;
           transition: all 0.3s ease;
       }

       .navbar-logo {
           font-size: 1.5rem;
           padding: 10px;
           text-decoration: none;
           color: inherit;
           font-weight: bold;
           display: flex;
           align-items: center;
       }

       .navbar-logo i {
           font-size: 1.5rem;
           margin-right: 10px;
       }

       .nav-menu {
           display: flex;
           list-style: none;
           margin: 0;
           padding: 0;
           align-items: center;
       }

       .nav-menu li {
           margin: 0 5px;
       }

       .nav-links {
           color: #000000;
           text-decoration: none;
           font-weight: 500;
           padding: 10px 20px;
           display: flex;
           align-items: center;
           font-size: 18px;
           transition: background 0.3s;
           margin-bottom: 15px;
       }

       .nav-links:hover {
           color: #fff;
           background-color: #003976;
           border-radius: 4px;
       }

       .nav-links i {
           margin-right: 8px;
           color: gray;
           transition: color 0.3s;
       }

       .nav-links:hover i {
           color: #ffffff;
       }

       .hamburger {
           display: none;
           cursor: pointer;
           font-size: 1.5rem;
       }

       .hamburger i {
           color: #000;
       }

       .side-menu {
           display: grid;
           position: fixed;
           top: 0;
           right: 0;
           width: 250px;
           height: 100vh;
           background-color: #ffffff;
           border-radius: 0 0 13px 13px;
           box-shadow: 0 5px 15px rgba(0, 0, 0, 0.25);
           padding: 10px;
           z-index: 1001;
           transform: translateX(100%);
           transition: transform 0.3s ease;
           grid-template-columns: repeat(4, auto);
       }

       .side-menu.active {
           transform: translateX(0);
       }

       .side-menu ul {
           list-style: none;
           padding: 0;
       }

       .side-menu li {
           margin: 0;
       }

       .side-menu .nav-links {
           padding: 15px;
           font-size: 16px;
           border-bottom: 1px solid #ddd;
       }

       @media (max-width: 768px) {
           .NavbarItems {
               height: auto;
               padding: 0 10px;
           }

           .nav-menu {
               display: none;
               width: 100%;
               flex-direction: column;
               align-items: flex-start;
           }

           .nav-menu.active {
               display: flex;
           }

           .hamburger {
               display: block;
               margin-left: auto;
           }
       }

       @media (min-width: 769px) {
           .side-menu {
               display: none;
           }
       }
          form {
             
              padding: 20px;
              border-radius: 10px;
              background-color: rgba(255, 255, 255, 0.7);
              box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
              width: 500px;
              margin: 0 auto;
          }
          
          label {
              display: block;
              margin-bottom: 10px;
              font-weight: bold;
          }
          
          select, textarea {
              width: 100%;
              padding: 10px;
              margin-bottom: 20px;
              border: 1px solid #ccc;
              border-radius: 5px;
              box-sizing: border-box;
          }
          button {
              display: flex;
              align-items: center;
              justify-content: center;
              background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
              color: #fff;
              border: none;
              padding: 10px 20px;
              border-radius: 5px;
              cursor: pointer;
              transition: background-color 0.3s ease, transform 0.3s ease;
          }
          
          button:hover {
            background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
              transform: scale(1.05);
          }
          
          button::before {
             
              
              margin-right: 50px;
          }
          a {
              display: inline-block;
              margin-top: 20px;
              color: #007bff;
              text-decoration: none;
              transition: color 0.3s ease;
          }
          
          a:hover {
              color: #0056b3;
          }
          
          
          form {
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
          
         .success-message {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #008000;
            color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

    </style>
</head>
<body>
    
    <form action="#" method="post">
        <label for="LeaderID">Group Leader:</label>
        <select name="LeaderID" id="LeaderID" required>
            <?php foreach ($leaders as $leader): ?>
                <option value="<?php echo htmlspecialchars($leader['LEAID']); ?>"><?php echo htmlspecialchars($leader['LEAID']); ?></option>
            <?php endforeach; ?>
        </select>
        <br>
        <label for="zoom_link">Zoom Link:</label>
        <textarea name="zoom_link" id="zoom_link" required></textarea>
        <br>
        <button type="submit"> <i class="fa fa-video-camera"></i>Send Zoom Link</button>
    </form>
    <div id="message-container"></div>

    <nav class="NavbarItems">
        <h1 class="navbar-logo">UNIBM</h1>
        <ul class="nav-menu">
       
        <a href="lecpanel.php" class="nav-links">Dashboad</a>
        <a href="seerequest.php" class="nav-links">Requests</a>
        <a href="downloadreport.php" class="nav-links">Download Reports</a>
        <a href="sendnotification.php" class="nav-links">Send Notification</a>
        <a href="sendzoommeetings.php" class="nav-links">Send Zoom Links</a>
        <a href="addevents.php" class="nav-links">Add Events</a><br>
         <a href="allocatemarks.php" class="nav-links">Add Marks</a><br>
            <a href="logout.php" class="nav-links">Logout</a>
        </ul>
        <div class="hamburger" id="menuButton">
            <i class="fa-solid fa-bars"></i>
        </div>
    </nav>

    <div class="side-menu" id="sideMenu">
        <ul>

        <a href="lecpanel.php" class="nav-links">Dashboad</a>
        <a href="seerequest.php" class="nav-links">Requests</a>
        <a href="downloadreport.php" class="nav-links">Download Reports</a>
        <a href="sendnotification.php" class="nav-links">Send Notification</a>
        <a href="sendzoommeetings.php" class="nav-links">Send Zoom Links</a>
        <a href="addevents.php" class="nav-links">Add Events</a><br>
         <a href="allocatemarks.php" class="nav-links">Add Marks</a><br>
            <a href="logout.php" class="nav-links">Logout</a>
        </ul>
    </div>

    <script>
        function toggleMenu() {
            const sideMenu = document.getElementById('sideMenu');
            sideMenu.classList.toggle('active');
        }

        function closeMenu(event) {
            const sideMenu = document.getElementById('sideMenu');
            const menuButton = document.getElementById('menuButton');
            if (!sideMenu.contains(event.target) && !menuButton.contains(event.target)) {
                sideMenu.classList.remove('active');
            }
        }

        document.getElementById('menuButton').addEventListener('click', toggleMenu);
        document.addEventListener('click', closeMenu);
        
    </script>

<div id="message-container"></div>

<script>
 

    function showSuccessMessage() {
        var messageContainer = document.getElementById("message-container");
        messageContainer.innerHTML = "<p class='success-message'>Your message was sent successfully!</p>";

    
        document.querySelector('.success-message').style.display = 'block';

       
        setTimeout(function() {
            document.querySelector('.success-message').style.display = 'none';
        }, 2000);
    }

    
    function submitForm(event) {
        event.preventDefault();  


        var formData = new FormData(event.target);  

        var xhr = new XMLHttpRequest();
        xhr.open('POST', event.target.action, true);  
        xhr.onload = function () {
            if (xhr.status === 200) {
                showSuccessMessage(); 
              
                event.target.reset();
            } else {
                console.error('An error occurred during submission.');
            }
        };

        xhr.send(formData);  
    }

    
    document.querySelector('form').addEventListener('submit', submitForm);
</script>
</body>
</html>
