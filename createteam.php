<?php

session_start();
require 'connection.php';

// team create with selected 3 members and 1 leader and 1 lec
if (!isset($_SESSION['UserSID']) || !isset($_SESSION['UserTable'])) {
    header("Location: index.php");
    exit();
}

$leaderID = $_SESSION['UserSID'];
$table = $_SESSION['UserTable']; 


$table = mysqli_real_escape_string($connection, $table);


$query = "SELECT Status FROM team WHERE LEAID='$leaderID' AND Status='Confirmed'";
$result = mysqli_query($connection, $query);
$teamConfirmed = mysqli_num_rows($result) > 0;

if ($teamConfirmed) {
    
    header("Location: leaderpanel.php");
    exit();
} else {
   
    $query = "SELECT Status FROM $table WHERE SID='$leaderID'";
    $result = mysqli_query($connection, $query);
    $rowresult = mysqli_fetch_assoc($result);
    $teamExists = $rowresult['Status'] === 'Leader' || $rowresult['Status'] === 'Team';

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$teamExists) {
        $members = array_filter($_POST['members'], fn($member) => !empty($member));
        $lecture_id = $_POST['lecture'];

        if (count($members) <= 3 && !empty($lecture_id)) {
            $members = array_map(function($member) use ($connection) {
                return mysqli_real_escape_string($connection, $member);
            }, $members);
            $members_list = implode(',', $members);

          
            $query_max_id = "SELECT MAX(CAST(SUBSTRING(TID, 2) AS UNSIGNED)) AS max_id FROM team WHERE TID LIKE 'T%'";
            $result = mysqli_query($connection, $query_max_id);
            $row = mysqli_fetch_assoc($result);
            $max_id = $row['max_id'];
            $next_id = $max_id === null ? 'T001' : 'T' . str_pad($max_id + 1, 3, '0', STR_PAD_LEFT);

        
            $status = "Pending";

          
            $query = "INSERT INTO team (TID, LEAID, MID, LID, Status) VALUES ('$next_id', '$leaderID', '$members_list', '$lecture_id', '$status')";
            mysqli_query($connection, $query);

          
            $query = "UPDATE $table SET Status='Leader' WHERE SID='$leaderID'";
            mysqli_query($connection, $query);

          
            foreach ($members as $member) {
                $query = "UPDATE $table SET Status='Team' WHERE SID='$member'";
                mysqli_query($connection, $query);
            }

            $_SESSION['message_sent'] = true;
            echo '<script>showSuccessMessage();</script>';
            
            header("Location: studentpanel.php");
            exit();
        }
    }
}


$query = "SELECT SID, Sname FROM $table WHERE Status='Member' AND SID!='$leaderID'";
$students = mysqli_query($connection, $query);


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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    

    <style>
    
     body {
         font-family: "Poppins", sans-serif;
         background-image: url('panelimage/studentbg2.jpg'); 
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-position: center;
        background-repeat: no-repeat;
        background-size :cover;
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
      
      .create-team {
          background-color: #fff;
          border-radius: 8px;
          background-color: rgba(255, 255, 255, 0.6);
          box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
          padding: 20px;
          max-width: 500px;
          width: 100%;
          margin: 20px;
        
      }
      .create-team {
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

      
      .create-team h3 {
          margin-top: 0;
          font-size: 24px;
          color: #333;
          text-align: center;
      }
      
      form {
          display: flex;
          flex-direction: column;
      }


      
      form label {
          margin: 10px 0 5px;
          font-size: 16px;
          color: #555;
      }
      
      form select {
          padding: 8px;
          border: 1px solid #ddd;
          border-radius: 4px;
          font-size: 16px;
          margin-bottom: 15px;
      }
      
      form button {
          padding: 10px;
          background-color: #4267B2;
          color: #fff;
          border: none;
          border-radius: 4px;
          font-size: 16px;
          cursor: pointer;
          background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
      }
      
      form button:hover {
        background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
          
      }
      
     
      a {
          display: inline-block;
          margin: 10px;
          color: #4267B2;
          text-decoration: none;
          font-size: 16px;
      }
      
      a:hover {
          text-decoration: underline;
          background-color: #00486a;
      }
      
        .button {
            
        font-weight: bold;
        margin-bottom: 50px;
        background-color: #003976;
        color: #FFFFFF;
        padding: 10px 20px; 
        border-radius: 25px;
        font-size: 1rem;
        text-decoration: none;
        background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
        display: inline-block; 
        }
    
      .button-container {
        text-align: center; 
        margin: 20px 0; 
       }

       .button:hover{

        background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
       }


    @media (max-width: 768px) {
        .create-team {
            padding: 15px;
            max-width: 90%;
        }
    
        form button {
            width: 100%;
        }
    }
    
    @media (max-width: 480px) {
        .create-team h3 {
            font-size: 20px;
        }
    
        form select, form button {
            font-size: 14px;
            padding: 6px;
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
</head>
<body>




<div class="create-team">
    <h3>Create Team</h3>
    <?php if ($teamExists): ?>
        <p>You have already created a team.</p>
    <?php else: ?>
        <form action="#" method="post">
            <label for="members1">Select Team Member 1:</label>
            <select name="members[]" id="members1">
                <option value=""></option>
                <?php
               
                mysqli_data_seek($students, 0); 
                while ($student = mysqli_fetch_assoc($students)): ?>
                    <option value="<?php echo htmlspecialchars($student['SID']); ?>">
                        <?php echo htmlspecialchars($student['Sname']); ?> (<?php echo htmlspecialchars($student['SID']); ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="members2">Select Team Member 2:</label>
            <select name="members[]" id="members2">
            <option value=""></option>
                <?php 

              
                mysqli_data_seek($students, 0); 
                while ($student = mysqli_fetch_assoc($students)): ?>
                    <option value="<?php echo htmlspecialchars($student['SID']); ?>">
                        <?php echo htmlspecialchars($student['Sname']); ?> (<?php echo htmlspecialchars($student['SID']); ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="members3">Select Team Member 3:</label>
            <select name="members[]" id="members3">
            <option value=""></option>
                <?php 

               
                mysqli_data_seek($students, 0); 
                while ($student = mysqli_fetch_assoc($students)): ?>
                    <option value="<?php echo htmlspecialchars($student['SID']); ?>">
                        <?php echo htmlspecialchars($student['Sname']); ?> (<?php echo htmlspecialchars($student['SID']); ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="lecture">Select Lecture:</label>
            <select name="lecture" id="lecture">
                <?php while ($lecture = mysqli_fetch_assoc($lectures)): ?>
                    <option value="<?php echo htmlspecialchars($lecture['LID']); ?>">
                        <?php echo htmlspecialchars($lecture['LName']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            
            <button type="submit">Create Team</button>
        </form>
    <?php endif; ?>
</div>

<div class="button-container">
    <a class="button" href="studentpanel.php">Back to Profile</a>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const memberSelects = document.querySelectorAll('select[name="members[]"]');
        
        function disableDuplicateOptions() {
            const selectedValues = Array.from(memberSelects).map(select => select.value);

            memberSelects.forEach(select => {
                Array.from(select.options).forEach(option => {
                    if (selectedValues.includes(option.value) && option.value !== select.value) {
                        option.disabled = true;
                    } else {
                        option.disabled = false;
                    }
                });
            });
        }

        memberSelects.forEach(select => {
            select.addEventListener('change', disableDuplicateOptions);
        });
    });
</script>

<div id="message-container"></div>

<script>
 

    function showSuccessMessage() {
        var messageContainer = document.getElementById("message-container");
        messageContainer.innerHTML = "<p class='success-message'>Create Team successfully!</p>";

    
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
