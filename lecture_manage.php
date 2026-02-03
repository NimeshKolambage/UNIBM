<?php
session_start();
require 'connection.php';

// lectuer crud
if (!isset($_SESSION['UserID'])) {
    header("Location: logout.php");
    exit();
}

$id = $_SESSION['UserID']; 
$currentDate = date('Y-m-d');


function createLectureTable($connection) {
    $sql = "CREATE TABLE IF NOT EXISTS lecture (
        LID VARCHAR(255) PRIMARY KEY,
        LName VARCHAR(255) NOT NULL,
        Image VARCHAR(255),
        Email VARCHAR(255) NOT NULL,
        Qualification VARCHAR(255),
        Password VARCHAR(255) NOT NULL
    )";
    return $connection->query($sql);
}




function getNextLectureID($connection) {
    $query_max_id = "SELECT MAX(CAST(SUBSTRING(LID, 5) AS UNSIGNED)) AS max_id FROM lecture WHERE LID LIKE 'Lec-%'";
    $result = $connection->query($query_max_id);
    $row = $result->fetch_assoc();
    
    
    $max_id = $row['max_id'] ?? 0;
    
   
    $next_id = 'Lec-' . str_pad($max_id + 1, 3, '0', STR_PAD_LEFT);
    return $next_id;
}



function addLecture($next_id, $lecName, $lecEmail, $lecQualification, $lecImage, $lecPassword, $connection) {
    $stmt = $connection->prepare("INSERT INTO lecture (LID, LName, Email, Qualification, Image, Password) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt === false) {
        echo "Error preparing statement: " . $connection->error;
        return false;
    }
    $stmt->bind_param("ssssss", $next_id, $lecName, $lecEmail, $lecQualification, $lecImage, $lecPassword);
    return $stmt->execute();
}


function updateLecture($id, $name, $email, $qualification, $image, $password, $connection) {
    $sql = "UPDATE lecture SET LName = ?, Email = ?, Qualification = ?, Image = ?";
    $params = [$name, $email, $qualification, $image];

    if ($password) {
        $sql .= ", Password = ?";
        $params[] = $password;
    }

    $sql .= " WHERE LID = ?";
    $params[] = $id;

    $stmt = $connection->prepare($sql);
    if ($stmt === false) {
        echo "Error preparing statement: " . $connection->error;
        return false;
    }
    
    $stmt->bind_param(str_repeat("s", count($params)), ...$params);
    return $stmt->execute();
}

function getLectureDetails($id, $connection) {
    $stmt = $connection->prepare("SELECT LName, Email, Qualification, Image FROM lecture WHERE LID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}



if (isset($_POST["btnSearchLecturer"])) {
    $lecID = $_POST["lecturerId"] ?? '';
    $lecturerDetails = getLectureDetails($lecID, $connection);

    if ($lecturerDetails) {
        $lecName = $lecturerDetails['LName'];
        $lecEmail = $lecturerDetails['Email'];
        $lecQualification = $lecturerDetails['Qualification'];
        $lecImage = $lecturerDetails['Image']; 
    } else {
        echo "<script>alert('Lecturer not found.');</script>";
    }
}





if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST["btnAddLecturer"])) {
        $lecName = $_POST["lecName"] ?? '';  
        $lecEmail = $_POST["lecEmail"] ?? '';  
        $lecQualification = $_POST["lecQualification"] ?? '';  
        $lecImage = ''; 

      
        if (isset($_FILES['lecPhoto']) && $_FILES['lecPhoto']['error'] === UPLOAD_ERR_OK) {
            $targetDir = 'lecprofile/';
            $lecImage = $targetDir . basename($_FILES['lecPhoto']['name']);

      
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

           
            if (!move_uploaded_file($_FILES['lecPhoto']['tmp_name'], $lecImage)) {
                echo "Error uploading file.";
                exit();
            }
        } else {
            echo "<script>alert('Fill The Image.'); window.location.href='lecture_manage.php';</script>";
            exit();
        }
        

        $lecPassword = password_hash($_POST["lecPassword"] ?? '', PASSWORD_DEFAULT);

        if (createLectureTable($connection)) {
            $next_id = getNextLectureID($connection);
            if (addLecture($next_id, $lecName, $lecEmail, $lecQualification, $lecImage, $lecPassword, $connection)) {
                echo "<script type='text/javascript'>alert('Lecture added successfully.');</script>";
            } else {
                echo "Error adding lecture.";
            }
        } else {
            echo "Error creating lecture table.";
        }
    }
}


if (isset($_POST["btnUpdateLecturer"])) {
    $lecID = $_POST["lecturerId"] ?? '';
    $lecName = $_POST["name"] ?? '';
    $lecEmail = $_POST["email"] ?? '';
    $lecQualification = $_POST["qualification"] ?? '';

    
    $existingDetails = getLectureDetails($lecID, $connection);
    $lecImage = $existingDetails['Image'];

    
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $targetDir = 'lecprofile/';
        $lecImage = $targetDir . basename($_FILES['photo']['name']);

       
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

       
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $lecImage)) {
            echo "Error uploading file.";
            exit();
        }
    }

    
    $lecPassword = !empty($_POST["password"]) ? password_hash($_POST["password"], PASSWORD_DEFAULT) : null;

   
    if (updateLecture($lecID, $lecName, $lecEmail, $lecQualification, $lecImage, $lecPassword, $connection)) {
        echo "<script type='text/javascript'>alert('Lecture updated successfully.');</script>";
    } else {
        echo "Error updating lecture.";
    }
}






   
function deleteLecture($id, $connection) {
    $stmt = $connection->prepare("DELETE FROM lecture WHERE LID = ?");
    $stmt->bind_param("s", $id);
    return $stmt->execute();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   
    if (isset($_POST["btnAddLecturer"])) {
       
    }

   
    if (isset($_POST["btnUpdateLecturer"])) {
        
    }

   
    if (isset($_POST["btnDeleteLecturer"])) {
        $lecID = $_POST["lecturerId"] ?? '';
        if (deleteLecture($lecID, $connection)) {
            echo "<script type='text/javascript'>alert('Lecture deleted successfully.');</script>";
        } else {
            echo "Error deleting lecture.";
        }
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
            background-position: center;
            background-repeat: no-repeat;
            background-size:cover; 
            font-family: "Poppins", sans-serif;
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

        .container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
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

<div class="container">
   
<div class="form-wrapper">
    <h1>Add Lecturer</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="lecName">Lecturer Name:</label>
        <input type="text" id="lecName" name="lecName" required>

        <label for="lecEmail">Email:</label>
        <input type="email" id="lecEmail" name="lecEmail" required>

        <label for="lecQualification">Qualification:</label>
        <input type="text" id="lecQualification" name="lecQualification">

        <label for="lecPhoto">Photo:</label>
        <input type="file" id="lecPhoto" name="lecPhoto">

        <label for="lecPassword">Password:</label>
        <input type="password" id="lecPassword" name="lecPassword" required>

        <button type="submit" name="btnAddLecturer">Add Lecturer</button>
    </form>
</div>


    
    <div class="form-wrapper">
        <h1>Update Lecturer</h1>
        <div class="form-wrapper">
        <form action="" method="post" enctype="multipart/form-data">
        <label for="lecturerId">Lecturer ID:</label>
        <input type="text" id="lecturerId" name="lecturerId"  value="<?= isset($lecID) ? htmlspecialchars($lecID) : '' ?>">
        
        <button type="submit" name="btnSearchLecturer">Search</button>

        <label for="name">Name:</label>
        <input type="text" id="name" name="name"  value="<?= isset($lecName) ? htmlspecialchars($lecName) : '' ?>">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?= isset($lecEmail) ? htmlspecialchars($lecEmail) : '' ?>">

        <label for="qualification">Qualification:</label>
        <input type="text" id="qualification" name="qualification" value="<?= isset($lecQualification) ? htmlspecialchars($lecQualification) : '' ?>">

        <label for="existingPhoto">Old Photo:</label>
        <?php if (isset($lecImage) && !empty($lecImage)): ?>
            <img src="<?= htmlspecialchars($lecImage) ?>" alt="Lecturer Image"  style="max-width: 100px; display: block; margin-bottom: 10px;">
        <?php endif; ?>

        <label for="photo">Upload New Photo:</label>
        <input type="file" id="photo" name="photo" >

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" >

        <button type="submit" name="btnUpdateLecturer">Update Lecturer</button>
    </form>
</div>

    </div>

   
    <div class="form-wrapper">
        <h1>Delete Lecturer</h1>
        <form action="" method="post">
            <label for="lecturerId">Lecturer ID:</label>
            <input type="text" id="lecturerId" name="lecturerId" required>

            <button type="submit" name="btnDeleteLecturer">Delete Lecturer</button>
        </form>
    </div>
</div>
</body>
</html>