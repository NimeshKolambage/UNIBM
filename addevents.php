<?php
require 'connection.php';

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}


session_start();

if (!isset($_SESSION['UserLID'])) {
    header("Location: logout.php");
    exit();
}


$lecturer_id = $_SESSION['UserLID'];


$query = "SELECT * FROM batch WHERE LID = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param('i', $lecturer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $batch_id = $_POST['batch_id'];
    $event_name = $_POST['event_name'];
    $event_description = $_POST['event_description'];
    $event_date = $_POST['event_date'];

    $insert_query = "INSERT INTO events (BID, LID, event_name, event_description, event_date) VALUES (?, ?, ?, ?, ?)";
    $insert_stmt = $connection->prepare($insert_query);
    $insert_stmt->bind_param('sssss', $batch_id, $lecturer_id, $event_name, $event_description, $event_date);
    $insert_stmt->execute();
    
      
      $_SESSION['message_sent'] = true;
      echo '<script>showSuccessMessage();</script>';
      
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
            margin-bottom:20px;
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
      
      
        form {
           width: 40%;
            margin: 0 auto;
            padding: 20px;
           
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.7);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="text"], input[type="date"], textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        button {
            background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 

        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007BFF;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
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
		
     
    </style>
</head>
<body>
    
    <form method="POST">
        <label for="batch_id">Select Batch:</label>
        <select name="batch_id" id="batch_id" required>
            <?php while ($row = $result->fetch_assoc()): ?>
                <option value="<?php echo htmlspecialchars($row['BID']); ?>"><?php echo htmlspecialchars($row['BID']); ?></option>
            <?php endwhile; ?>
        </select>

        <label for="event_name">Event Name:</label>
        <input type="text" name="event_name" id="event_name" required>

        <label for="event_description">Event Description:</label>
        <textarea name="event_description" id="event_description" required></textarea>

        <label for="event_date">Event Date:</label>
        <input type="date" name="event_date" id="event_date" required>

        <button type="submit">Add Event</button>
    </form>
  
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
