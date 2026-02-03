<?php
session_start();
require 'connection.php';


if (!isset($_SESSION['UserSID']) || !isset($_SESSION['UserTable'])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['UserSID'];
$table = $_SESSION['UserTable'];


$query = "SELECT * FROM team WHERE (LEAID='$id' OR FIND_IN_SET('$id', MID)) AND Status='Confirmed'";
$result = mysqli_query($connection, $query);
$team = mysqli_fetch_assoc($result);

$members = [];
if ($team) {
   
    $member_ids = explode(',', $team['MID']);
   
    foreach ($member_ids as $member_id) {
        $member_query = "SELECT * FROM $table WHERE SID='$member_id'";
        $member_result = mysqli_query($connection, $member_query);
        $member = mysqli_fetch_assoc($member_result);
        if ($member) {
            $members[] = $member;
        }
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
            background-image: url('panelimage/studentbg2.jpg'); 
            font-weight: bold;
            margin: 0;
            padding: 0;
            height:100vh;
            background-position: center;
             background-repeat: no-repeat;
             background-size:cover; 
           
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
               
                background-image: url('panelimage/studentbg2.jpg'); 
                background-size: cover; 
                background-position: center;
                background-repeat: no-repeat;
               
            }
        }
        h1 {
            text-align: center;
            color: #333;
            margin-top: 20px;
        }
        .team-profile {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .card {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.7);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 600px;
            margin-top: 95px;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .card {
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
        .card:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        h3, h4 {
            color: #003976;
            margin-bottom: 10px;
            font-size: 1.5rem;
            
        }
        p {
            
            margin: 5px 0;
        }
        .member-card {
            border-top: 1px solid #ddd;
            padding-top: 10px;
            margin-top: 10px;
        }
        a {
            display: block;
            text-align: center;
            margin: 20px 0;
            color: #007BFF;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        a:hover {
            background-color: #00486a;
        }
        .button {
        font-weight: bold;
        margin-bottom: 50px;
        background-color: #003976;
        color: #FFFFFF;
        background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
        padding: 15px 20px; 
        border-radius: 25px;
        font-size: 1rem;
        text-decoration: none;
        
        display: inline-block; 
        }
        .button:hover{
            background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
        }
    
      .button-container {
        text-align: center; 
        margin: 20px 0; 
       }
       strong {
         color: gray;
       }



        @media (max-width: 600px) {
            .card {
                padding: 15px;
            }
            h1 {
                font-size: 1.5rem;
                margin-top: 15px;
            }
            h3, h4 {
                font-size: 1.2rem;
            }
            p {
                font-size: 1rem;
            }
            a {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>


   
    <?php if ($team) { ?>
        <div class="team-profile">
            <div class="card">
                <h3>Your Team Details</h3>
                <p><strong>Team ID:</strong> <?php echo htmlspecialchars($team['TID']); ?></p>
                <p><strong>Leader ID:</strong> <?php echo htmlspecialchars($team['LEAID']); ?></p>
                <h4>Members</h4>
                <?php foreach ($members as $member) { ?>
                    <div class="member-card">
                        <p><strong>Member ID:</strong> <?php echo htmlspecialchars($member['SID']); ?></p>
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($member['Sname']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($member['Email']); ?></p>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } else { ?>
        <p>No confirmed team found.</p>
    <?php } ?>

    
    <div class="button-container">
    <a class="button" href="studentpanel.php">Back to Profile</a>
</div>
   
  
</body>
</html>

