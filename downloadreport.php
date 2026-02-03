<?php
session_start();
require 'connection.php';


if (!isset($_SESSION['UserLID'])) {
    header("Location: login.php");
    exit();
}

$lid = $_SESSION['UserLID'];

$query = "SELECT * FROM report WHERE LID='$lid'";
$result = mysqli_query($connection, $query);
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
             
              background-image: url('panelimage/adminbg2.jpg'); 
              background-size: cover; 
              background-position: center;
              background-repeat: no-repeat;
             
          }
      }
        

        
      .report-container {

          display: flex; 
          justify-content: center; 
          align-items: center; 
          width: 100%; 
          height: auto; 
          margin: 0 auto; 
      }
      
      .report-box {
          width: 100%;
          max-width: 400px; 
          flex-direction: column; 
          border: 1px solid #ddd;
          background-color: rgba(255, 255, 255, 0.8);
         box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
          border-radius: 8px;
          margin: 10px;
          padding: 20px;
          text-align: center;
          transition: transform 0.3s ease, box-shadow 0.3s ease;
      }
       .report-box:hover {
           transform: translateY(-5px);
           box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
       }
       
       
       .report-box h3 {
           font-size: 1.2em;
           margin-bottom: 15px;
       }
       
       
       .download-link {
           color:linear-gradient(45deg, #098dc1 0%, #003976 100%);
           text-decoration: none;
           font-weight: bold;
           position: relative;
           display: inline-block;
           padding-right: 30px;
           
       }
       
       .download-link:before {
           content: "\f019"; 
           font-family: "Font Awesome 5 Free";
           font-weight: 900;
           position: absolute;
           right: 0;
           top: 0;
           font-size: 1.2em;
           animation: download-bounce 1s infinite;
       }
       
       
       @keyframes download-bounce {
           0%, 100% {
               transform: translateY(0);
           }
           50% {
               transform: translateY(-5px);
           }
       }
       
       .download-link:hover {
           color:linear-gradient(45deg, #066c99 0%, #002a5a 100%);
       }
       
     
       @media screen and (max-width: 600px) {
           .report-box {
               width: 100%;
               margin: 10px 0;
           }
       
           .responsive-btn {
               width: 100%;
               padding: 15px;
           }
       }
       @media (max-width: 768px) {
           .report-box {
               width: 45%; 
           }
       }
       
       @media (max-width: 480px) {
           .report-box {
               width: 100%; 
           }
       }
           
          
       
        .NavbarItems {
            background-color: #ffffff;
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
    </style>
</head>
<body>
    
<div class="report-container">
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div class="report-box">
        <h3>Report ID: <?php echo htmlspecialchars($row['RID']); ?></h3>
        <p>Group Leader ID: <?php echo htmlspecialchars($row['LEAID']); ?></p>
        <a class="download-link" href="download_report.php?rid=<?php echo htmlspecialchars($row['RID']); ?>">Download</a>
    </div>
    <?php } ?>
</div>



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

<?php
mysqli_close($connection);
?>
    
</body>
</html>



