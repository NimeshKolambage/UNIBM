<?php


session_start();
require 'connection.php';

if (!isset($_SESSION['UserSID']) || !isset($_SESSION['UserTable'])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['UserSID'];
$table = $_SESSION['UserTable'];

$stmt = $connection->prepare("SELECT * FROM $table WHERE SID = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$stmt2 = $connection->prepare("SELECT LEAID FROM team WHERE LEAID = ?");
$stmt2->bind_param("s", $id);
$stmt2->execute();
$result2 = $stmt2->get_result();
$isTeamLeader = ($result2->num_rows > 0);

$stmt3 = $connection->prepare("SELECT Status FROM team WHERE Status = 'Pending' AND LEAID = ?");
$stmt3->bind_param("s", $id);
$stmt3->execute();
$result3 = $stmt3->get_result();
$pending = ($result3->num_rows > 0);

$stmt4 = $connection->prepare("SELECT Status FROM team WHERE Status = 'Confirmed' AND LEAID = ?");
$stmt4->bind_param("s", $id);
$stmt4->execute();
$result4 = $stmt4->get_result();
$confirmed = ($result4->num_rows > 0);


$connection->close();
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
         margin: 0;
         padding: 0;
         font-family: "Poppins", sans-serif;
         font-weight: bold;
         background-image: url('panelimage/studentbg.jpg');
         background-position: center;
         background-repeat: no-repeat;
         background-size: cover;
    
    
       }


        @media only screen and (max-width: 768px) {
            body {
               
                background-image: url('panelimage/studentbg.jpg');
                background-size: cover; 
                background-position: center;
                background-repeat: no-repeat;
              
            }
        }
        
       
        @media only screen and (max-width: 480px) {
            body {
               
                background-image: url('panelimage/student.jpg'); 
                background-size: cover; 
                background-position: center;
                background-repeat: no-repeat;
               
            }
        }

        .NavbarItems {
          
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 18px; margin-bottom: 50px;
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

        .container {
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          

   
         }
               
         
         .profile-card {
             background: white;
             width: 400px;
             padding: 35px;
             border-radius: 20px;
             background-color: rgba(255, 255, 255, 0.7);
             box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
             text-align: center;
             position: relative;
             opacity: 0;
             transform: scale(0.9);
             animation: fadeInScale 1s forwards;
             margin-top: 190px;
         }
                  @keyframes fadeInScale {
             0% {
                 opacity: 0;
                 transform: scale(0.9);
             }
             100% {
                 opacity: 1;
                 transform: scale(1);
             }
         }
         .profile-image {
             position: absolute;
             top: -60px;
             left: 50%;
             transform: translateX(-50%);
             width: 120px;
             height: 120px;
             border-radius: 50%;
             border: 5px solid white;
             background-color: white;
             overflow: hidden;
         }
         
         .profile-image img {
             width: 100%;
             height: 100%;
             object-fit: cover;
         }
         
         h3 {
             font-size: 24px;
             margin: 70px 0 10px; 
         }
         
         p {
           
            margin: 20px 20px; 
            text-align: left; 
            line-height: 1.5; 
         }
         
        
         
          
     
      @media (max-width: 768px) {
          .card {
              flex-direction: column;
              max-width: 900%;
          }
      
          .card-left, .card-right {
              width: 100%;
              padding: 20px;
          }
      
          .card-left img {
              max-width: 100px;
              max-height: 100px;
          }
      
          .card-right h3 {
              font-size: 22px;
          }
      
          .card-right p {
              font-size: 14px;
          }
      
      
      }
      
      @media (max-width: 480px) {
          .profile {
              margin-top: 150px;
          }
      
          .card-right h3 {
              font-size: 20px;
          }
      
          .card-right p {
              font-size: 12px;
          }
      
          nav a {
              padding: 8px 15px;
              font-size: 12px;
          }
      }

   
         @media (max-width: 768px) {
             .card {
                 max-width: 100%;
             }
             .card-left img {
                 width: 100px;
                 height: 100px;
             }
         }
         @media (max-width: 480px) {
             .card-left img {
                 max-width: 90px;
             }
         }
    </style>
</head>
<body>


<div class="container">
<div class="profile-card">
    <div class="card-content">
        <div class="profile-image">
            <img src="<?php echo htmlspecialchars($row['Image']); ?>" alt="Profile Image">
        </div>
        
        <h3><?php echo htmlspecialchars($row['Sname']); ?></h3>

        <p><strong>ID:</strong> <?php echo htmlspecialchars($row['SID']); ?></p>
        <p><strong>Email:</strong><?php echo htmlspecialchars($row['Email']); ?></p>
        <p><strong>Job Role:</strong><?php echo htmlspecialchars($row['Status']); ?></p>

      
    </div>
</div>

</div>



<nav class="NavbarItems">
        <h1 class="navbar-logo">UNIBM</h1>
        <ul class="nav-menu">
    


    <a href="createteam.php?batch=<?php echo htmlspecialchars($table); ?>" class="nav-links">Create Team</a>
    <a href="viewteam.php" class="nav-links">View Team</a>
    <?php if ($pending && $confirmed)  { ?>
        <a href="viewteam.php" class="nav-links">View Team</a>
    <?php } ?>
    <?php if ($isTeamLeader) { ?>
        <a href="upload.php" class="nav-links">Upload Report </a>
        <a href="requestappointment.php" class="nav-links">Request Appointment</a>
        <a href="viewmeetings.php" class="nav-links">View Zoom Meetings</a>

    <?php } ?>

    <a href="seenotifications.php" class="nav-links">Notifications</a>
    <a href="viewevents.php" class="nav-links">View Events</a>
    <a href="viewmarks.php" class="nav-links">View Marks</a>
    <a href="logout.php"  class="nav-links">Logout</a>
    </ul>
        <div class="hamburger" id="menuButton">
            <i class="fa-solid fa-bars"></i>
        </div>
    </nav>


    <div class="side-menu" id="sideMenu">
        <ul>
        <a href="createteam.php?batch= <?php echo htmlspecialchars($table); ?>" class="nav-links">Create Team</a>
   
    <?php if ($pending || $confirmed) { ?>
        <a href="viewteam.php" class="nav-links">View Team</a>
    <?php } ?>
    <?php if ($isTeamLeader) { ?>
        <a href="upload.php" class="nav-links">Upload Report </a>
        <a href="requestappointment.php" class="nav-links">Request Appointment</a>
        <a href="viewmeetings.php" class="nav-links">View Zoom Meetings</a>

    <?php } ?>

    <a href="seenotifications.php" class="nav-links">Notifications</a>
    <a href="viewevents.php" class="nav-links">View Events</a>
    <a href="viewmarks.php" class="nav-links">View Marks</a>
    <a href="logout.php"  class="nav-links">Logout</a>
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
</body>
</html>