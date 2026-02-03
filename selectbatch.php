<?php
session_start();
require 'connection.php';

//use to admin panel select batch
if (!isset($_SESSION['UserID'])) {
    header("Location: logout.php");
    exit();
}


function getAvailableBIDs($connection) {
    $sql = "SELECT BID FROM batch";
    $result = $connection->query($sql);

    if ($result->num_rows > 0) {
        $bids = [];
        while ($row = $result->fetch_assoc()) {
            $bids[] = $row['BID'];
        }
        return $bids;
    } else {
        return [];
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['batch'])) {
    $selectedBatch = $_GET['batch'];
    header("Location: student_manage.php?batch=$selectedBatch");
    exit();
}


$bids = getAvailableBIDs($connection);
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
            font-family: "Poppins", sans-serif;
            background-image: url('panelimage/adminbg.jpg'); 
            background-size: cover;
             background-position: center;
             background-repeat: no-repeat;
             background-attachment: fixed;
             
             padding: 0;
             display: flex;
             justify-content: center;
             align-items: center;
             height: 100vh;
             
        }

        @media only screen and (max-width: 768px) {
            body {
               
                background-image: url('panelimage/adminbg.jpg');
                background-size: cover; 
                background-position: center;
                background-repeat: no-repeat;
              
            }
        }
        
       
        @media only screen and (max-width: 480px) {
            body {
               
                background-image: url('panelimage/adminbg.jpg'); 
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

        .content {
            margin: 100px auto 0 auto;
            padding: 20px;
            max-width: 1200px;
            width: 90%;
            font-size: 16px;
            color: #333;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease-out forwards;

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
 
      .form-container {
          background-color: white;
          padding: 20px;
          border-radius: 8px;
          background-color: rgba(255, 255, 255, 0.3);
         box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
          width: 300px;
          margin-top: 50px;
      }
      
      .form-container  {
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
      
      h1 {
          text-align: center;
          margin-bottom: 20px;
      }
      
      label {
          display: block;
          margin-bottom: 10px;
      }
      
      select {
          width: 100%;
          padding: 8px;
          margin-bottom: 20px;
          border-radius: 4px;
          border: 1px solid #ccc;
      }
      
      input[type="submit"] {
          width: 100%;
          padding: 10px;
          background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
          color: white;
          border: none;
          border-radius: 4px;
          cursor: pointer;
      }
      
      input[type="submit"]:hover {
          background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
      }
      .panel-link {
          display: block;
          text-align: center;
          margin-top: 20px;
          text-decoration: none;
          color: #007BFF;
      }
      
      .panel-link:hover {
          text-decoration: underline;
      }
      
              </style>
      </head>
      <body>
      <nav class="NavbarItems">
              <h1 class="navbar-logo">UNIBM</h1>
        <ul class="nav-menu">

            <a href="adminpanel.php" class="nav-links" id="Dashboad">Dashboard</a>
            <a href="add_batch.php" class="nav-links">Batch</a>
            <a href="#" class="nav-links" id="selectBatchBtn">Student</a>
            <a href="lecture_manage.php" class="nav-links">Lecture</a>
            <a href="admin_manage.php" class="nav-links">Admin</a>
            <a href="logout.php" class="nav-links">Logout</a>

        </ul>
        <div class="hamburger" id="menuButton">
            <i class="fa-solid fa-bars"></i>
        </div>
    </nav>

    <div class="side-menu" id="sideMenu">
        <ul>

            <a href="adminpanel.php" class="nav-links" id="Dashboad">Dashboard</a>
            <a href="add_batch.php" class="nav-links">Batch</a>
            <a href="#" class="nav-links" id="selectBatchBtn">Student</a>
            <a href="lecture_manage.php" class="nav-links">Lecture</a>
            <a href="admin_manage.php" class="nav-links">Admin</a>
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
    <div class="form-container">
        <h1>Select Batch</h1>
        <form method="GET" action="">
            <label for="batch"> Batch:</label>
            <select name="batch" id="batch" required>
                <?php
                foreach ($bids as $bid) {
                    echo "<option value=\"$bid\">$bid</option>";
                }
                ?>
            </select>
            <br><br>
            <input type="submit" value="Next">
        </form>
       
    </div>


</body>
</html>
