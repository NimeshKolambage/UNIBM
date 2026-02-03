<?php
session_start();
require 'connection.php';

// make batch notification
if (!isset($_SESSION['UserLID'])) {
    header("Location: login.php");
    exit();
}

$lecturerID = $_SESSION['UserLID'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $batchID = $_POST['BatchID'];
    $message = $_POST['message'];

    $batchID = mysqli_real_escape_string($connection, $batchID);
    $message = mysqli_real_escape_string($connection, $message);


    $query_max_id = "SELECT MAX(CAST(SUBSTRING(NID, 2) AS UNSIGNED)) AS max_id FROM notifications WHERE NID LIKE 'N%'";
    $result = mysqli_query($connection, $query_max_id);
    $row = mysqli_fetch_assoc($result);
    $max_id = $row['max_id'];

    $next_id = $max_id === null ? 'N001' : 'N' . str_pad($max_id + 1, 3, '0', STR_PAD_LEFT);

    $query = "INSERT INTO notifications (NID, LID, BatchID, message,created_at) VALUES ('$next_id', '$lecturerID', '$batchID', '$message',NOW() )";
    if (mysqli_query($connection, $query)) {
       
    $_SESSION['message_sent'] = true;
    echo '<script>showSuccessMessage();</script>';
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}




$query_batches = "SELECT BID FROM batch WHERE LID='$lecturerID'";
$result_batches = mysqli_query($connection, $query_batches);
$batches = [];
while ($row = mysqli_fetch_assoc($result_batches)) {
    $batches[] = $row['BID'];
}

mysqli_close($connection);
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
    
      form {
    width: 400px;
    margin: 0 auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    background-color: rgba(255, 255, 255, 0.7);
    box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
    animation: fadeIn 0.5s ease-in-out;
}

@keyframes fadeIn {
    0% {
        opacity: 0;
        transform: translateY(-20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    animation: fadeInUp 0.5s ease-in-out;
}

@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

select, textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 1em;
    transition: border-color 0.3s ease-in-out;
}

textarea {
    height: 100px;
    width:95%;
    resize: none;
}

select:focus, textarea:focus {
    border-color: #007bff;
    outline: none;
}


.animation-icon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 40px;
    height: 40px;
    background-size: cover;
    animation: rotate 2s infinite linear;
}

@keyframes rotate {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}


.loading-icon {
    background-image: url('loading-icon.gif');
}

.success-icon {
    background-image: url('success-icon.png');
}


.animated-button {
    padding: 10px 20px;
    background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s ease-in-out;
}

.animated-button:hover {
    background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
}

.animated-button .fa-icon {
    margin-right: 5px;
    animation: spin 2s infinite linear;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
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
    </style>
        
        </style>
</head>
<body>

    <form action="#" method="post">
        <label for="BatchID">Batch ID:</label>
        <select name="BatchID" id="BatchID" required>
            <?php foreach ($batches as $batchID): ?>
                <option value="<?php echo htmlspecialchars($batchID); ?>"><?php echo htmlspecialchars($batchID); ?></option>
            <?php endforeach; ?>
        </select>

        <label for="message">Message:</label>
        <textarea name="message" id="message" required></textarea>

        <button class="animated-button" type="submit"> <i class="fa-solid fa-play fa-icon"></i>Send Message</button>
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
