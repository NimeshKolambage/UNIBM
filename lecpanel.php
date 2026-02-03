<?php
session_start();
require 'connection.php';


if (!isset($_SESSION['UserLID'])) {
    header("Location: index.php");
    exit();
}

$lid = $_SESSION['UserLID'];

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
           
           
           background-image: url('panelimage/lectuerbg2.jpg'); 
           margin: 0;
           padding: 0;
           font-family: "Poppins", sans-serif;
           background-position: center;
           background-repeat: no-repeat;
           background-size:cover; 
           
         
        

      }
      @media only screen and (max-width: 768px) {
          body {
             
              background-image: url('panelimage/lectuerbg2.jpg');
              background-size: cover; 
              background-position: center;
              background-repeat: no-repeat;
            
          }
      }
      
     
      @media only screen and (max-width: 480px) {
          body {
             
              background-image: url('panelimage/lectuerbg2.jpg'); 
              background-size: cover; 
              background-position: center;
              background-repeat: no-repeat;
             
          }
      }



        .NavbarItems {
            background-color: #ffffff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 18px;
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

      
        .content {

         color:white;
         text-align: center;
         margin: 100px auto 0 auto;
         padding-top: 400px;
         padding: 20px;
         max-width: 720px;
         width: 90%;
         padding-top: 120px;
         opacity: 0;
         transform: translateY(20px);
         animation: fadeInUp 0.6s ease-out forwards;
         }
         
         .content p {
         margin-bottom: 20px;
         line-height: 1.6;
         }
         
         @keyframes fadeInUp {
         to {
             opacity: 1;
             transform: translateY(0);
         }
         }
         
         @media (max-width: 768px) {
         .content {
             padding: 15px;
             font-size: 14px;
             animation: fadeInUp 0.8s ease-out forwards;
         }
         }
         
         @media (max-width: 480px) {
         .content {
             padding: 10px;
             font-size: 13px;
             animation: fadeInUp 1s ease-out forwards;
         }
         }

        .admin-advice {
          display: flex;
          flex-wrap: wrap; 
          justify-content: center;
          margin-top: 60px;
          position: relative;
          padding-bottom: 100px; 
        }
        
        .admin-advice ul {
          list-style-type: none;
          padding: 0;
          display: flex; 
          flex-wrap: wrap; 
          justify-content: center; 
        }
        
        .admin-advice li {
            background-color: rgba(255, 255, 255, 0.6);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
          margin: 15px;
          padding: 20px;
          width: 300px;
          border-radius: 10px;
          box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
          transition: transform 0.3s ease;
          text-align: center;
          position: relative;
        }
        
        .admin-advice li:hover {
          transform: scale(1.05);
        }
        
        .admin-advice li:before {
          content: attr(data-description);
          font-size: 12px;
          color: #555;
          position: absolute;
          top: -20px;
          left: 10px;
          background-color: #fff;
          padding: 5px;
          border-radius: 5px;
          box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .admin-advice li:after {
          content: "";
          display: block;
          height: 5px;
          width: 50px;
          background-color: #007BFF;
          margin: 10px auto 0 auto;
        }

        @media (max-width: 480px) {
         .content {

              padding: 10px;
              font-size: 14px;
                
           }

         }
        
        </style>
</head>
<body>
   



    <nav class="NavbarItems">
        <h1 class="navbar-logo">UNIBM</h1>
        <ul class="nav-menu">
       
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
        <a href="seerequest.php" class="nav-links">Requests</a>
        <a href="downloadreport.php" class="nav-links">Download Reports</a>
        <a href="sendnotification.php" class="nav-links">Send Notification</a>
        <a href="sendzoommeetings.php" class="nav-links">Send Zoom Links</a>
        <a href="addevents.php" class="nav-links">Add Events</a><br>
         <a href="allocatemarks.php" class="nav-links">Add Marks</a><br>
            <a href="logout.php" class="nav-links">Logout</a>
        </ul>
    </div>

    <div class="content" id="contentArea">
    <h1>Welcome To The Lecture Dashboad </h1>
    <h3>This reflects the lecturer’s role in guiding students and maintaining academic standards within the system</h3>
</div>

<div class="admin-advice">
    
    <ul>
        <li>Ensure all lecture materials are prepared and accessible to students before the session.</li>
        <li>Regularly engage with students to gauge understanding and encourage participation.</li>
        <li>Keep track of attendance and participation to monitor student progress.</li>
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