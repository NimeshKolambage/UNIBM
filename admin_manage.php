<?php
session_start();
require 'connection.php';

//admin crud here
if (!isset($_SESSION['UserID'])) {
    header("Location: logout.php");
    exit();
}

$id = $_SESSION['UserID']; 
$currentDate = date('Y-m-d');


function addAdmin($adminID, $adminName, $adminPassword, $connection) {
    $adminPasswordHashed = password_hash($adminPassword, PASSWORD_DEFAULT);
    $stmt = $connection->prepare("INSERT INTO adminlogin (AID, UserName, Password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $adminID, $adminName, $adminPasswordHashed);
    return $stmt->execute();
}


function deleteAdmin($adminID, $connection) {
    $stmt = $connection->prepare("DELETE FROM adminlogin WHERE AID = ?");
    $stmt->bind_param("s", $adminID);
    return $stmt->execute();
}


function updateAdmin($adminID, $adminName, $adminPassword, $connection) {
    $adminPasswordHashed = password_hash($adminPassword, PASSWORD_DEFAULT);
    $stmt = $connection->prepare("UPDATE adminlogin SET UserName = ?, Password = ? WHERE AID = ?");
    $stmt->bind_param("sss", $adminName, $adminPasswordHashed, $adminID);
    return $stmt->execute();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["btnAddAdmin"])) {
    $adminID = isset($_POST["adminID"]) ? $_POST["adminID"] : '';
    $adminName = isset($_POST["adminName"]) ? $_POST["adminName"] : '';
    $adminPassword = isset($_POST["adminPassword"]) ? $_POST["adminPassword"] : '';

    if (addAdmin($adminID, $adminName, $adminPassword, $connection)) {
        echo "<script type='text/javascript'>alert('Admin added successfully');</script>";
    } else {
        echo "Error adding admin.";
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["btnDeleteAdmin"])) {
    $adminID = isset($_POST["adminID"]) ? $_POST["adminID"] : '';

    if (deleteAdmin($adminID, $connection)) {
        echo "<script type='text/javascript'>alert('Admin deleted successfully');</script>";
    } else {
        echo "Error deleting admin.";
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["btnUpdateAdmin"])) {
    $adminID = isset($_POST["adminID"]) ? $_POST["adminID"] : '';
    $adminName = isset($_POST["adminName"]) ? $_POST["adminName"] : '';
    $adminPassword = isset($_POST["adminPassword"]) ? $_POST["adminPassword"] : '';

    if (updateAdmin($adminID, $adminName, $adminPassword, $connection)) {
        echo "<script type='text/javascript'>alert('Admin updated successfully');</script>";
    } else {
        echo "Error updating admin.";
    }
}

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
           
             
            
            background-image: url('panelimage/adminbg.jpg'); 
            margin: 0;
            font-family: "Poppins", sans-serif;
            background-position: center;
            background-repeat: no-repeat;
            background-size:cover; 
            
          
         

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
        }

        .nav-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-links {
            color: #000;
            text-decoration: none;
            font-weight: 500;
            padding: 10px 20px;
            font-size: 18px;
            transition: background 0.3s;
        }

        .nav-links:hover {
            color: #fff;
            background-color: #003976;
            border-radius: 4px;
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
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.25);
            padding: 10px;
            z-index: 1001;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }

        .side-menu.active {
            transform: translateX(0);
        }

        @media (max-width: 768px) {
            .NavbarItems {
                height: auto;
                padding: 0 10px;
            }
            .nav-menu {
                display: none;
            }
            .hamburger {
                display: block;
            }
        }

        .content {

           
            margin: 200px auto;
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

        .container {
        display: flex;
        justify-content: space-between;
        gap: 25px;
        flex-wrap: wrap;
     }
     
     .form-wrapper {
         flex: 1;
         background-color: #fff;
         padding: 20px;
         border-radius: 8px;
         background-color: rgba(255, 255, 255, 0.3);
         box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
         min-width: 300px;
         max-width: 500px;
         box-sizing: border-box;
     }
     
     @media (max-width: 600px) {
         .form-wrapper {
             width: 100%;
         }
     }
     
     .form-wrapper h1 {
         font-size: 1.5em;
         text-align: center;
         margin-bottom: 20px;
     }
     
     .form-wrapper label {
         display: block;
         margin: 10px 0 5px;
         font-weight: bold;
     }
     
     .form-wrapper input[type="text"],
     .form-wrapper input[type="password"] {
         width: calc(100% - 22px);
         padding: 10px;
         margin-bottom: 15px;
         border-radius: 4px;
         border: 1px solid #ddd;
     }
     
     .form-wrapper button {
         display: block;
         width: 100%;
         padding: 10px;
         border: none;
         border-radius: 4px;
         background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
         color: #fff;
         font-size: 16px;
         cursor: pointer;
         margin-top: 10px;
     }
     
     .form-wrapper button:hover {
         background: linear-gradient(45deg, #066c99 0%, #002a5a 100%);
     }
     
     
         </style>
     </head>
     <body>
        
     <nav class="NavbarItems">
         <h1 class="navbar-logo">UNIBM</h1>
         <ul class="nav-menu">
             <a href="adminpanel.php" class="nav-links" id="Dashboard">Dashboard</a>
             <a href="add_batch.php" class="nav-links">Batch</a>
             <a href="selectbatch.php" class="nav-links" id="selectBatchBtn">Student</a>
             <a href="lecture_manage.php" class="nav-links">Lecturers</a>
             <a href="admin_manage.php" class="nav-links">Admin</a>
             <a href="logout.php" class="nav-links">Logout</a>
         </ul>
         <div class="hamburger" id="menuButton">
             <i class="fa-solid fa-bars"></i>
         </div>
     </nav>
     
     <div class="side-menu" id="sideMenu">
             <ul>
     
        <a href="adminpanel.php" class="nav-links" id="Dashboard">Dashboard</a>
        <a href="add_batch.php" class="nav-links">Batch</a>
        <a href="selectbatch.php" class="nav-links" id="selectBatchBtn">Student</a>
        <a href="lecture_manage.php" class="nav-links">Lecturers</a>
        <a href="admin_manage.php" class="nav-links">Admin</a>
        <a href="logout.php" class="nav-links">Logout</a>
        </ul>
    </div>

    
    <div class="content">
        <div class="container">
           
            <div class="form-wrapper">
                <h1>Add Admin</h1>
                <form method="POST">
                    <label for="adminID">Admin ID</label>
                    <input type="text" id="adminID" name="adminID" required>
                    <label for="adminName">Admin Name</label>
                    <input type="text" id="adminName" name="adminName" required>
                    <label for="adminPassword">Admin Password</label>
                    <input type="password" id="adminPassword" name="adminPassword" required>
                    <button type="submit" name="btnAddAdmin">Add Admin</button>
                </form>
            </div>

            <div class="form-wrapper">
                <h1>Update Admin</h1>
                <form method="POST">
                    <label for="adminID">Admin ID</label>
                    <input type="text" id="adminID" name="adminID" required>
                    <label for="adminName">Admin Name</label>
                    <input type="text" id="adminName" name="adminName" required>
                    <label for="adminPassword">Admin Password</label>
                    <input type="password" id="adminPassword" name="adminPassword" required>
                    <button type="submit" name="btnUpdateAdmin">Update Admin</button>
                </form>
            </div>


            <div class="form-wrapper">
                <h1>Delete Admin</h1>
                <form method="POST">
                    <label for="adminID">Admin ID</label>
                    <input type="text" id="adminID" name="adminID" required>
                    <button type="submit" name="btnDeleteAdmin">Delete Admin</button>
                </form>
            </div>
        </div>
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
    <script>
        document.getElementById('selectBatchBtn').addEventListener('click', function(e) {
            e.preventDefault(); 
            window.location.href = 'selectbatch.php';
            document.getElementById('contentArea').innerHTML = '<p>Loading content from selectbatch.php...</p>';
            fetch('selectbatch.php')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('contentArea').innerHTML = data;
                })
                .catch(error => {
                    document.getElementById('contentArea').innerHTML = '<p>Failed to load content.</p>';
                });
        });
    </script>
</body>
</html>
