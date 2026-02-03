<?php
session_start();
require 'connection.php';


if (!isset($_SESSION['UserLID'])) {
    header("Location: login.php");
    exit();
}



if(isset($_POST["confirm"]))
{
    header("Refresh:0");
}

if (isset($_POST['confirm'])) {
    $tid = $_POST['tid'];

   
    $updateQuery = "UPDATE team SET Status='Confirmed' WHERE TID='$tid'";
    if (mysqli_query($connection, $updateQuery)) {
        echo "<script>alert('Team confirmed successfully.')</script>";
    } else {
        echo "Error confirming team: " . mysqli_error($connection);
    }
}
if(isset($_POST['reject'])) {
    $tid = $_POST['tid'];


    $leaderid = "SELECT LEAID FROM team WHERE TID ='$tid'";
    $id = mysqli_query($connection, $leaderid);
    
    if ($id) {
        $result = mysqli_fetch_assoc($id);
        
        if ($result && isset($result['LEAID'])) { 
            $leaid = $result['LEAID'];
            
            $batchTableNames = substr($leaid, 0, strpos($leaid, '-')); 
            $batchTableName = trim($batchTableNames);
            
            $teamsql = "SELECT MID FROM team WHERE TID='$tid'";
            $teamresult = mysqli_query($connection, $teamsql);
            
            if ($teamresult) {
                $teamrow = mysqli_fetch_assoc($teamresult);
                $mids = $teamrow['MID']; 
                
                if ($mids) {
                    $midarray = explode(',', $mids);
                    foreach ($midarray as $mid) {
                        $mid = trim($mid);
                        $updateMemberStatus = "UPDATE $batchTableName SET Status='Member' WHERE SID='$mid'";
                        mysqli_query($connection, $updateMemberStatus);
                    }
                }
    
                $update_query = "UPDATE $batchTableName SET Status='Member' WHERE SID='$leaid'";
                if (!mysqli_query($connection, $update_query)) {
                    echo "Error updating member status: " . mysqli_error($connection);
                }
            } else {
                echo "Error fetching MID: " . mysqli_error($connection);
            }
        } else {
            echo "Error: LEAID not found.";
        }
    } else {
        echo "Error fetching LEAID: " . mysqli_error($connection);
    }
    
    $deleteteam = "DELETE FROM team where TID = '$tid'";
    mysqli_query($connection, $deleteteam);
    
    echo "<script>alert('Team rejected successfully.')</script>";
}



$lecid = $_SESSION['UserLID'];

$query = "SELECT * FROM team WHERE LID='$lecid' AND Status='Pending'";
$result = mysqli_query($connection, $query);


if (isset($_POST['confirm'])) {
    $tid = $_POST['tid'];

   
    $updateQuery = "UPDATE team SET Status='Confirmed' WHERE TID='$tid'";
    if (mysqli_query($connection, $updateQuery)) {
        echo "<script>alert('Team confirmed successfully.')</script>";
    } else {
        echo "Error confirming team: " . mysqli_error($connection);
    }
    
    
mysqli_close($connection);
}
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
    padding: 20px;
    font-family: "Poppins", sans-serif;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover; 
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
            background-color: rgba(255, 255, 255, 0.8);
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

        .pending-teams-container {
            display: flex;
            justify-content: center; 
            align-items: center;
            gap: 20px;
            width: auto;
            margin : 50px auto;
            margin-top:200px;
            animation: fadeInUp 0.6s ease-out forwards;
        }
   
   @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        
        .team-notification {
         
            border: 1px solid #ddd;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
       
        .team-notification p {
            margin: 10px 0;
            font-size: 1em;
            color: #333;
            flex-grow: 1;
        }
        
      
        .action-buttons {
            display: flex;
            justify-content: flex-start;
            gap: 10px;
        }
        
        button.confirm-btn,
        button.reject-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s ease;
        }
        
        button.confirm-btn {
            background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
            color: white;
        }
        
        button.confirm-btn:hover {
            background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
        }
        
        button.reject-btn {
            background-color: #ff4136;
            color: white;
        }
        
        button.reject-btn:hover {
            background-color: #e03e2d;
        }
        
       
        @media (max-width: 768px) {
            .pending-teams-container {
                width: auto;
            }
        
            .team-notification {
                padding: 15px;
            }
        
           
            .action-buttons {
                flex-direction: column;
                gap: 10px;
            }
        
            button.confirm-btn,
            button.reject-btn {
                width: 100%;
                margin-right: 0;
            }
        }
        
        
        
    </style>
</head>
<body>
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

<h1></h1>
<div class="pending-teams-container">
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div class="team-notification">
        <p><strong>TID:</strong> <?php echo htmlspecialchars($row['TID']); ?></p>
        <p><strong>LEAID:</strong> <?php echo htmlspecialchars($row['LEAID']); ?></p>
        <p><strong>MID:</strong> <?php echo htmlspecialchars($row['MID']); ?></p>
        <div class="action-buttons">
            <form action="#" method="post">
                <input type="hidden" name="tid" value="<?php echo htmlspecialchars($row['TID']); ?>">
                <button type="submit" name="confirm" class="confirm-btn">Confirm</button>
                <button type="submit" name="reject" class="reject-btn">Reject</button>
            </form>
        </div>
    </div>
    <?php } ?>
</div>




</body>
</html>