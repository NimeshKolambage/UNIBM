<?php
session_start();
require 'connection.php';


if (!isset($_SESSION['UserSID']) || !isset($_SESSION['UserTable'])) {
    header("Location: login.php");    
    exit();
}

$id = $_SESSION['UserSID'];


$query_check_report = "SELECT RID, report FROM report WHERE LEAID='$id'";
$result_check_report = mysqli_query($connection, $query_check_report);
$report_exists = mysqli_num_rows($result_check_report) > 0;

if ($report_exists) {
    $row_report = mysqli_fetch_assoc($result_check_report);
    $existing_report_id = $row_report['RID'];
    $existing_report_path = $row_report['report'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    
    $query_leader = "SELECT LID FROM team WHERE LEAID='$id'";
    $result_leader = mysqli_query($connection, $query_leader);
    
    if (mysqli_num_rows($result_leader) > 0) {
        $row_leader = mysqli_fetch_assoc($result_leader);
        $lid = $row_leader['LID'];
    } else {
        echo "No team or lecturer found.";
        exit();
    }

    $leaID = $_SESSION['UserSID'];
    $table = $_SESSION['UserTable']; 
    
    
    $table = mysqli_real_escape_string($connection, $table);
    $lid = mysqli_real_escape_string($connection, $lid);
    
    if (isset($_FILES['report']) && $_FILES['report']['error'] == 0) {
        $fileTmpPath = $_FILES['report']['tmp_name'];
        $fileName = $_FILES['report']['name'];
        $fileSize = $_FILES['report']['size'];
        $fileType = $_FILES['report']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $uploadFileDir = './uploads/';
        $dest_path = $uploadFileDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            if ($report_exists) {
             
                $query_update = "UPDATE report SET report='$dest_path' WHERE RID='$existing_report_id'";
                if (mysqli_query($connection, $query_update)) {
                    $_SESSION['message_sent'] = true;
                       echo '<script>showSuccessMessage();</script>';
              
                    unlink($existing_report_path);
                } else {
                    echo "Error: " . mysqli_error($connection);
                }
            } else {
              
                $query_max_id = "SELECT MAX(CAST(SUBSTRING(RID, 2) AS UNSIGNED)) AS max_id FROM report WHERE RID LIKE 'R%'";
                $result = mysqli_query($connection, $query_max_id);
                $row = mysqli_fetch_assoc($result);
                $max_id = $row['max_id'];
            
                $next_id = $max_id === null ? 'R001' : 'R' . str_pad($max_id + 1, 3, '0', STR_PAD_LEFT);

                $query_insert = "INSERT INTO report (RID, LEAID, LID, report) VALUES ('$next_id', '$leaID', '$lid', '$dest_path')";
                if (mysqli_query($connection, $query_insert)) {
                    $_SESSION['message_sent'] = true;
                       echo '<script>showSuccessMessage();</script>';
                } else {
                    echo "Error: " . mysqli_error($connection);
                }
            }
        } else {
            echo "Error uploading the file.";
        }
    } else {
        echo "No file uploaded or there was an upload error.";
    }
}
mysqli_close($connection);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIBM</title>
    <style>
             body {
                 font-family: "Poppins", sans-serif;
                 font-weight: bold;
                 display: flex;
                 justify-content: center;
                 align-items: center;
                 min-height: 100vh;
                 margin: 0;
                 padding: 20px;
                 background-image: url('panelimage/studentbg2.jpg'); 
                 background-position: center;
                 background-repeat: no-repeat;
                 background-size: cover; 
             }
             
             @media only screen and (max-width: 768px) {
                 body {
                     background-image: url('panelimage/studentbg2.jpg');
                     background-size: cover; 
                     background-position: center;
                     background-repeat: no-repeat;
                 }
             }
             
             @media only screen and (max-width: 480px) {
                 body {
                     background-image: url('panelimage/adminbg2.jpg'); 
                     background-size: cover; 
                     background-position: center;
                     background-repeat: no-repeat;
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

             
             form {
                 padding: 20px;
                 border-radius: 8px;
                 background-color: rgba(255, 255, 255, 0.8); 
                 box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
                 max-width: 400px;
                 width: 100%;
                 box-sizing: border-box;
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

         label {
             font-size: 1rem;
             margin-bottom: 10px;
             display: block;
         }
         
         input[type="file"] {
             font-size: 1rem;
             padding: 10px;
             margin-bottom: 20px;
             width: 100%;
             box-sizing: border-box;
         }
         
         button {
             background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
             color: white;
             border: none;
             padding: 12px;
             font-size: 1rem;
             border-radius: 5px;
             cursor: pointer;
             width: 100%;
             transition: background-color 0.3s ease;
         }
         
         button:hover {
             background: linear-gradient(45deg, #066c99 0%, #002a5a 100%);
         }
         
         p {
             margin-top: 20px;
             font-size: 0.9rem;
         }
         
         a {
             color: #007bff;
             text-decoration: none;
             font-size: 0.9rem;
             display: inline-block;
             margin-top: 20px;
             transition: color 0.3s ease;
         }
         
         a:hover {
             background-color: #00486a;
         }
         
         
         .button-container {
             display: flex;
             justify-content: center;
             align-items: center;
             gap: 20px; 
             margin: 2px 0;
             flex-wrap: wrap; 
             
         }
         
         .button {
             background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
             color: white;
             border: none;
             padding: 12px;
             font-size: 1rem;
             border-radius: 5px;
             cursor: pointer;
             width: 94%;
             transition: background-color 0.3s ease;
         }
         
         .button:hover {
             background: linear-gradient(45deg, #066c99 0%, #002a5a 100%);
         }
         
         
         @media (max-width: 768px) {
             .button-container {
                 gap: 10px;
             }
         
             .button {
                 width: 45%;
             }
         }
         
         @media (max-width: 480px) {
             .button-container {
                 flex-direction: column;
                 gap: 10px; 
             }
         
             .button {
                 width: 100%; 
             }
         
             form {
                 padding: 15px;
             }
         
             button {
                 font-size: 0.9rem;
                 padding: 10px;
             }
         
             label, input[type="file"] {
                 font-size: 0.9rem;
             }
         
             p, a {
                 font-size: 0.8rem;
             }
         }
         
    </style>
</head>
<body>
    <form action="#" method="post" enctype="multipart/form-data">
        <label for="report">Upload Your Report:</label>
        <input type="file" name="report" id="report" accept=".pdf" required>
        <button type="submit"><?php echo $report_exists ? 'Update Report' : 'Upload Report'; ?></button>
        <?php if ($report_exists): ?>
       <a class="button" href="<?php echo htmlspecialchars($existing_report_path); ?>" target="_blank">View Report</a>
    <?php endif; ?>
    <div class="button-container">
    <a class="button" href="studentpanel.php">Back to Profile</a>
</div>
    </form>
    
    <div id="message-container"></div>

<script>
 

    function showSuccessMessage() {
        var messageContainer = document.getElementById("message-container");
        messageContainer.innerHTML = "<p class='success-message'>Upload Report successfully!</p>";

    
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

