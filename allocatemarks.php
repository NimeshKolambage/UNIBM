<?php
require 'connection.php';

//allocate mark for student with select batches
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
$stmt->bind_param('s', $lecturer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['batch_id'])) {
        $batch_id = $_POST['batch_id'];

      
        $students_query = "SELECT SID FROM $batch_id";
        $students_result = mysqli_query($connection, $students_query);
        
        if ($students_result) {
            while ($student = mysqli_fetch_assoc($students_result)) {
                $student_id = $student['SID'];

                if (isset($_POST['submit_' . $student_id])) {
                    $subject = $_POST['marks'][$student_id]['subject'];
                    $marks = (int) $_POST['marks'][$student_id]['marks'];
                    
                 
                    $check_query = "SELECT MID FROM marks WHERE SID = ? AND subject = ?";
                    $check_stmt = $connection->prepare($check_query);
                    $check_stmt->bind_param('ss', $student_id, $subject);
                    $check_stmt->execute();
                    $check_result = $check_stmt->get_result();
                    
                    if ($check_result->num_rows > 0) {

                       
                        $update_query = "UPDATE marks SET marks = ? WHERE SID = ? AND subject = ?";
                        $update_stmt = $connection->prepare($update_query);
                        $update_stmt->bind_param('iss', $marks, $student_id, $subject);
                        $update_stmt->execute();

                    } else {
                     
                        $insert_query = "INSERT INTO marks (MID, SID, subject, marks) VALUES (?, ?, ?, ?)";
                        $query_max_id = "SELECT MAX(CAST(SUBSTRING(MID, 2) AS UNSIGNED)) AS max_id FROM marks WHERE MID LIKE 'M%'";
                        $resultids = mysqli_query($connection, $query_max_id);
                        $rowids = mysqli_fetch_assoc($resultids);
                        $max_id = $rowids['max_id'];
                    
                        $next_id = $max_id === null ? 'M0001' : 'M' . str_pad($max_id + 1, 4, '0', STR_PAD_LEFT);
                        $insert_stmt = $connection->prepare($insert_query);
                        $insert_stmt->bind_param('sssi', $next_id, $student_id, $subject, $marks);
                        $insert_stmt->execute();
                    }

                  
                   $_SESSION['message_sent'] = true;
                   echo "<script>showSuccessMessage('$student_id');</script>";

                }
            }
        } else {
            echo "Error fetching student data.";
        }
    }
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



      .container {
          display: flex; 
          max-width: 1200px;
          margin: 0 auto;
          gap: 20px; 
          padding: 20px;
      }
      
      .form-panel {
      
           border-radius: 8px;
           background-color: rgba(255, 255, 255, 0.7);
           box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
           padding: 20px;
         
      }

      .container {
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
      
      .result-panel {
          margin-top: 9%;
          border-radius: 8px;
          background-color: rgba(255, 255, 255, 0.7);
          box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
          padding: 20px;
          width: 100%; 
          max-width: 600px; 
          margin-left: auto; 
          margin-right: auto; 
          flex: 1;
          max-height: 400px;
          overflow-y: auto; 
      }
      h1 {
          text-align: center;
          margin-bottom: 20px;
          font-size: 24px;
      }
      
      label, select, input {
          width: 85%;
          margin-bottom: 15px;
          padding: 10px; 
          font-size: 16px;
      }
      
      select, input[type="text"], input[type="number"] {
          border: 1px solid #ccc;
          border-radius: 4px;
      }
      
      table {
          width: 100%; 
          border-collapse: collapse;
          margin: 20px auto; 
          font-size: 16px;
      }
      
      th, td {
          padding: 12px;
          text-align: center; 
          border: 1px solid #ccc;
      }
      
      th {
          background-color: #3333;
          font-weight: bold;
      }
      
      input[type="submit"] {
          width: 90%;
          padding: 1px;
          background-color: #007BFF;
          color: #fff;
          border: none;
        
          font-size: 16px;
          cursor: pointer;
      }
      
      button {
          width: 100%;
          padding: 12px;
          background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
          color: #fff;
          border: none;
          border-radius: 4px;
          font-size: 16px;
          cursor: pointer;
      }
      
      input[type="submit"]:hover, button:hover {
          background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
      }
      
             
              @media (max-width: 768px) {
                  .form-panel, .result-panel {
                      flex: 100%;
                      max-width: 100%;
                  }
      
                  .result-panel {
                      padding-left: 0;
                  }
              }
      
      
      .panel-link:hover {
          background-color: #0056b3;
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
        .success-message {
          display: none;
          background-color: #d4edda; 
          color: #155724; 
          border: 1px solid #c3e6cb; 
          padding: 10px;
          margin-top: 10px;
          border-radius: 5px;
          animation: fadeIn 0.5s, fadeOut 0.5s 2s; 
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
       
   <div class="container">
        <div class="form-panel">
            <form method="POST">
                <label for="batch_id">Select Batch:</label>
            <select name="batch_id" id="batch_id" required onchange="this.form.submit()">
                <option value="">Select a batch</option>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($row['BID']); ?>">
                        <?php echo htmlspecialchars($row['BID']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </form>
    </div>
 </div>

 <div class="result-panel" id="result-panel">
    <?php if (isset($_POST['batch_id'])): ?>
        <?php
        $batch_id = $_POST['batch_id'];
       
        $students_query = "SELECT * FROM $batch_id";
        $students_result = mysqli_query($connection, $students_query);
        ?>

        <form method="POST">
            <input type="hidden" name="batch_id" value="<?php echo htmlspecialchars($batch_id); ?>">
            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($student = mysqli_fetch_assoc($students_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['SID']); ?></td>
                            <td><input type="text" name="marks[<?php echo htmlspecialchars($student['SID']); ?>][subject]"></td>
                            <td><input type="number" name="marks[<?php echo htmlspecialchars($student['SID']); ?>][marks]"></td>
                            <td><button type="submit" name="submit_<?php echo htmlspecialchars($student['SID']); ?>">Submit</button></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </form>
    <?php endif; ?>
</div>


<div id="message-container">
        <p class='success-message' style="display: none;"></p>
    </div>

    <script>
        function showSuccessMessage(studentId) {
            var messageContainer = document.getElementById("message-container");
            messageContainer.innerHTML = `<p class='success-message'>Marks for student ID ${studentId} updated successfully!</p>`;
            messageContainer.querySelector('.success-message').style.display = 'block';

            setTimeout(function() {
                messageContainer.querySelector('.success-message').style.display = 'none';
            }, 2000);
        }
    </script>



</body>
</html>
