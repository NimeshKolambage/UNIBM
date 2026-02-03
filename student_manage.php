<?php
session_start();
require 'connection.php';


if (!isset($_SESSION['UserID'])) {
    header("Location: logout.php");
    exit();
}

$id = $_SESSION['UserID']; 
$currentDate = date('Y-m-d');


function createBatchTable($batchName, $connection) {
    $sql = "CREATE TABLE IF NOT EXISTS $batchName (
        SID VARCHAR(100) PRIMARY KEY,
        Sname VARCHAR(255) NOT NULL,
        Email VARCHAR(255) NOT NULL,
        Age INT,
        Image VARCHAR(255),
        Password VARCHAR(255) NOT NULL,
        Date DATE,
        Status varchar(100) 
    )";
    
    return $connection->query($sql);
}


$selectedBatch = isset($_GET['batch']) ? $_GET['batch'] : '';


function getNextID($batchName, $connection) {
    $query_max_id = "SELECT MAX(CAST(SUBSTRING(SID, LENGTH('$batchName') + 2) AS UNSIGNED)) AS max_id FROM $batchName WHERE SID LIKE '$batchName-%'";
    $result = mysqli_query($connection, $query_max_id);
    $row = mysqli_fetch_assoc($result);
    $max_id = $row['max_id'];

    if ($max_id === null) {
       
        $next_id = $batchName .'-'.'001';
    } else {
      
        $next_id = $batchName .'-'. str_pad($max_id + 1, 3, '0', STR_PAD_LEFT);
    }

    return $next_id;
}

$status="Member";

//user adding here
function addStudentToBatch($next_id, $batchName, $sname, $email, $age, $image, $Password, $currentDate,$status, $connection) {
    $studentPasswordHashed = password_hash($Password, PASSWORD_DEFAULT);
    $stmt = $connection->prepare("INSERT INTO $batchName (SID, Sname, Email, Age, Image, password, Date,Status) VALUES (?, ?, ?, ?, ?, ?, ?,?)");
    $stmt->bind_param("sssissss", $next_id, $sname, $email, $age, $image, $studentPasswordHashed, $currentDate,$status);
    return $stmt->execute();
}




if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["btnadd"]) && $selectedBatch) {
    $sname = isset($_POST["sname"]) ? $_POST["sname"] : '';
    $email = isset($_POST["email"]) ? $_POST["email"] : '';
    $age = isset($_POST["age"]) ? $_POST["age"] : '';
    $image = ''; 



   
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $image = 'stprofile/' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $image);
    }

    $password = isset($_POST["password"]) ? $_POST["password"] : '';

    if (createBatchTable($selectedBatch, $connection)) {
        $next_id = getNextID($selectedBatch, $connection);
        if (addStudentToBatch($next_id, $selectedBatch, $sname, $email, $age, $image, $password, $currentDate,$status, $connection)) {
            echo "<script type='text/javascript'>alert('Student added successfully to the batch: $selectedBatch');</script>";
        } else {
            echo "Error adding student to batch.";
        }
    } else {
        echo "Error creating batch table.";
    }
}

function updateStudent($selectedBatch, $sid, $sname, $email, $age, $image, $password, $status, $connection) {
    $studentPasswordHashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $connection->prepare("UPDATE $selectedBatch SET Sname=?, Email=?, Age=?, Image=?, Password=?, Status=? WHERE SID=?");
    $stmt->bind_param("ssissss", $sname, $email, $age, $image, $studentPasswordHashed, $status, $sid);
    return $stmt->execute();
}



if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["btnnupdate"])) {
    $batch = isset($_POST["batch"]) ? $_POST["batch"] : '';
    $sid = isset($_POST["userId"]) ? $_POST["userId"] : '';
    $sname = isset($_POST["name"]) ? $_POST["name"] : '';
    $email = isset($_POST["email"]) ? $_POST["email"] : '';
    $age = isset($_POST["age"]) ? $_POST["age"] : '';
    $image = '';
    
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $image = 'stprofile/' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $image);
    }

    $password = isset($_POST["password"]) ? $_POST["password"] : '';
    $status = isset($_POST["status"]) ? $_POST["status"] : 'Member'; 

    if (updateStudent($batch, $sid, $sname, $email, $age, $image, $password, $status, $connection)) {
        header("Location: student_manage.php?batch=$batch&update=success&sid=$sid");
    } else {
        header("Location: student_manage.php?batch=$batch&update=error&sid=$sid");
    }
}


//delete user here
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["btnDeleteStudent"])) {
    $sid = isset($_POST["userId"]) ? $_POST["userId"] : '';
    $selectedBatch = isset($_POST["batch"]) ? $_POST["batch"] : '';
    
    if (!empty($sid) && !empty($selectedBatch)) {
        
        $stmt = $connection->prepare("DELETE FROM $selectedBatch WHERE SID = ?");
        $stmt->bind_param("s", $sid);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            echo "<script>alert('Student deleted successfully from the batch: $selectedBatch');</script>";
        } else {
            echo "<script>alert('Error: No student found with the specified ID in batch: $selectedBatch');</script>";
        }
        
        $stmt->close();
    } else {
        echo "<script>alert('Error: Batch name or student ID is missing');</script>";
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
    <script type="text/javascript">
      
      
        function showAlert() {
            const urlParams = new URLSearchParams(window.location.search);
            const updateStatus = urlParams.get('update');
            const id =urlParams.get('sid');
            
            if (updateStatus === 'success') {
                alert("Student information updated successfully for "+id);
            } else if (updateStatus === 'error') {
                alert("Error updating student information. Please try again.");
            }
        }

        window.onload = showAlert;
    </script>
    <style>
        body {
           
           
            font-family: "Poppins", sans-serif;
            background-image: url('panelimage/adminbg.jpg'); 
            background-size: cover;
             background-position: center;
             background-repeat: no-repeat;
             background-attachment: fixed;
            margin: 45px;
            padding: 70px;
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
            margin: 50px auto;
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

        .container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .form-wrapper {
            flex: 1;
            
            padding: 20px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
            min-width: 300px;
            max-width: 500px;
            box-sizing: border-box;
        }

        .form-wrapper {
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
        .form-wrapper input[type="email"],
        .form-wrapper input[type="password"],
        .form-wrapper input[type="number"],
        .form-wrapper input[type="file"] {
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

        .logout {
            display: block;
            margin-top: 20px;
            text-align: center;
        }

        .logout a {
            text-decoration: none;
            color: #007bff;
            font-size: 16px;
            font-weight: bold;
        }

        .logout a:hover {
            color: #0056b3;
        }

        @media (max-width: 1200px) {
            .form-wrapper {
                flex: 1 1 100%;
                max-width: none;
            }
        }

        .form-wrapper select {
    width: calc(100% - 22px);
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 4px;
    border: 1px solid #ddd;
    background-color: #fff; 
    font-size: 16px; 
    color: #333; 
    appearance: none; 
    background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"%3E%3Cpath fill="%23333" d="M4.8 6.5l3.2 3.2 3.2-3.2h-6.4z"/%3E%3C/svg%3E'); 
    background-repeat: no-repeat;
    background-position: right 10px center; 
    background-size: 12px; 
}

.form-wrapper select:focus {
    border-color: #098dc1; 
    outline: none; 
    box-shadow: 0 0 5px rgba(0, 141, 193, 0.5); 
}

    </style>


</head>
<body>
<nav class="NavbarItems">
        <h1 class="navbar-logo">UNIBM</h1>
        <ul class="nav-menu">

            <a href="adminpanel.php" class="nav-links" id="Dashboad">Dashboard</a>
            <a href="add_batch.php" class="nav-links">Batch</a>
            <a href="selectbatch.php" class="nav-links" id="selectBatchBtn">Student</a>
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
            <a href="selectbatch.php" class="nav-links" id="selectBatchBtn">Student</a>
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
    <div class="container">
        <div class="form-wrapper">
            <h1>Add Student</h1>
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="batch" value="<?php echo htmlspecialchars($selectedBatch); ?>">
                <label for="sname">Name:</label>
                <input type="text" id="sname" name="sname" required>

                <label for="age">Age:</label>
                <input type="number" id="age" name="age" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="photo">Photo:</label>
                <input type="file" id="photo" name="photo">

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <button type="submit" name="btnadd">Add User</button>
            </form>
        </div>

        <div class="form-wrapper">
            <h1>Update Student</h1>
            <form action="student_manage.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="batch" value="<?php echo htmlspecialchars($selectedBatch); ?>">
        <label for="userId">User ID:</label>
        <input type="text" id="userId" name="userId" required>

        <label for="name">Name:</label>
        <input type="text" id="name" name="name">

        <label for="age">Age:</label>
        <input type="number" id="age" name="age">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email">

        <label for="photo">Photo:</label>
        <input type="file" id="photo" name="photo">

        <label for="password">Password:</label>
        <input type="password" id="password" name="password">

        <label for="status">Status:</label>
        <select id="status" name="status" required>
            <option value="Member">Member</option>
            <option value="Team">Team</option>
            <option value="Leader">Leader</option>
        </select>

        <button type="submit" name="btnnupdate">Update User</button>
    </form>
        </div>

        <div class="form-wrapper">
            <h1>Delete Student</h1>
            <form action="" method="post">
                <label for="userId">User ID:</label>
                <input type="text" id="userId" name="userId" required>

                <button type="submit" name="btnDeleteStudent">Delete User</button>
            </form>
        </div>
    </div>

  
</body>
</html>