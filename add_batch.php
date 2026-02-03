<?php
session_start();
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // add new batch
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $batch = mysqli_real_escape_string($connection, $_POST['batch']);
        $lecture = mysqli_real_escape_string($connection, $_POST['lecture']);

        $checkQuery = "SELECT * FROM batch WHERE BID = '$batch'";
        $result = mysqli_query($connection, $checkQuery);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('Batch already exists.')</script>";
        } else {
            $insertQuery = "INSERT INTO batch (BID, LID) VALUES ('$batch', '$lecture')";
            if (mysqli_query($connection, $insertQuery)) {
                echo "Batch and Lecturer added successfully.";
            } else {
                echo "Error: " . mysqli_error($connection);
            }
        }
    }

    
    if (isset($_POST['action']) && $_POST['action'] == 'update') {
        $oldBatchId = mysqli_real_escape_string($connection, $_POST['old_batch_id']);
        $newBatchId = mysqli_real_escape_string($connection, $_POST['new_batch_id']);
        $lecture = mysqli_real_escape_string($connection, $_POST['lecture']);

        
        $updateQuery = "UPDATE batch SET BID = '$newBatchId', LID = '$lecture' WHERE BID = '$oldBatchId'";
        if (mysqli_query($connection, $updateQuery)) {
            echo "Batch updated successfully.";
        } else {
            echo "Error: " . mysqli_error($connection);
        }
    }
}

$batchesQuery = "SELECT * FROM batch";
$batches = mysqli_query($connection, $batchesQuery);

$query = "SELECT * FROM lecture";
$lectures = mysqli_query($connection, $query);

mysqli_close($connection);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIBM</title>
    <link href="https://fonts.googleapis.com/css2?family=Arimo:wght@400;700&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            display: flex;
            justify-content: center;
        }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
       
       .form-wrapper {
            background-color: rgba(255, 255, 255, 0.3);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
            min-width: 300px;
            max-width: 500px;
            box-sizing: border-box;
        }
        .lecture {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ddd;
            background-color: white;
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
            color:white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        .form-wrapper button:hover {
            background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
        }
       
        input[type="button"],
        input[type="submit"],
        input[type="hidden"] {
            display: block;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
            font-size: 16px;
            cursor: pointer;
            color:white;
            margin-top: 10px;
        }
        
        input[type="button"]:hover,
        input[type="submit"]:hover {
            background: linear-gradient(45deg, #066c99 0%, #002a5a 100%);
        }
       
      
        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 80%;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
            border-radius: 10px;
            overflow: hidden;
        }

        table th, table td {
            padding: 15px;
            border: 1px solid #ddd;
            font-weight: bold;
        }

        table th {
            background-color: rgba(255, 255, 255, 0.3);

            color: black;
        }

        table td {
            background-color: rgba(255, 255, 255, 0.3);

        }

        table th, table td {
            width: 33.33%; 
        }

        table tr:hover {
            background-color: rgba(255, 255, 255, 0.3);

        }

        h2 {
            text-align: center;
            margin-top: 50px;
            font-size: 24px;
            color: black;
        }

      
        @media (max-width: 600px) {
            .form-wrapper {
                width: 100%;
            }

            table {
                width: 90%; 
            }

            table th, table td {
                padding: 10px;
                font-size: 14px; 
            }
        }

        table input[type="text"] {
            width: 150px; 
            padding: 10px;
            border: 1px solid #ddd; 
            border-radius: 4px; 
            background-color: rgba(255, 255, 255, 0.9); 
            font-size: 16px; 
            transition: border-color 0.3s; 
        }
        
      
        table input[type="text"]:focus {
            border-color: #003976; 
            outline: none; 
        }
        
           table select {
            width: 160px; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            background-color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            cursor: pointer; 
            transition: border-color 0.3s; 
        }
        
      
        table select:focus {
            border-color: #003976; 
            outline: none; 
        }
       
        table input[type="submit"] {
            background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
            color: white; 
            border: none; 
            border-radius: 4px; 
            padding: 10px 15px;
            cursor: pointer; 
            transition: background 0.3s; 
        }
        
        table input[type="submit"]:hover {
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
    <div class="form-wrapper">
        <h1>Add Batch</h1>
        <form method="POST" action="#">
            <label for="batch">Batch:</label>
            <input type="text" id="batch" name="batch" required>

            <label for="lecture">Select Batch Lecturer:</label>
            <select name="lecture" id="lecture" class="lecture" required>
                <?php while ($lecture = mysqli_fetch_assoc($lectures)): ?>
                    <option value="<?php echo htmlspecialchars($lecture['LID']); ?>">
                        <?php echo htmlspecialchars($lecture['LName']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <input type="hidden" name="action"  value="add" >
            <button type="submit" >Add Batch</button>
        </form>
    </div>
</div>

<h2>Update Batches</h2>
    <table border="1">
        <tr>
            <th>Batch ID</th>
            <th>Lecturer ID</th>
            <th>Action</th>
        </tr>
        <?php while ($batch = mysqli_fetch_assoc($batches)): ?>
            <tr>
                <td><?php echo htmlspecialchars($batch['BID']); ?></td>
                <td><?php echo htmlspecialchars($batch['LID']); ?></td>
                <td>
                    <form action="" method="post" style="display:inline;">
                        <input type="hidden" name="old_batch_id" value="<?php echo htmlspecialchars($batch['BID']); ?>">
                        <input type="text" name="new_batch_id" placeholder="New Batch ID" required>
                        <select name="lecture" required>
                            <?php 
                            
                            mysqli_data_seek($lectures, 0);
                            while ($lecture = mysqli_fetch_assoc($lectures)): ?>
                                <option value="<?php echo htmlspecialchars($lecture['LID']); ?>">
                                    <?php echo htmlspecialchars($lecture['LName']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <input type="hidden" name="action" value="update">
                        <input type="submit" value="Update" onclick="return confirm('Are you sure you want to update this batch?');">
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>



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