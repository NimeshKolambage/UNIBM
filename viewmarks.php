<?php
require 'connection.php';

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}


session_start();

if (!isset($_SESSION['UserSID'])) {
    header("Location: logout.php");
    exit();
}

$student_id = $_SESSION['UserSID'];


$query = "SELECT subject, marks FROM marks WHERE SID = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param('s', $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIBM</title>
    <style>
        body {
            background-image: url('panelimage/studentbg2.jpg'); 
             margin: 0;
			 padding: 0;
             font-family: "Poppins", sans-serif;
             background-position: center;
             background-repeat: no-repeat;
             background-size:cover; 
             height: 100vh;
            text-align: center;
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

        
        table {
            width: 90%;
            max-width: 600px;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: rgba(255, 255, 255, 0.7);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
           
            margin-top:100px;
        }

        .table{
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

        thead {
           
            color: black;
            background-color: rgba(255, 255, 255, 0.7);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
           
   
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #dee2e6;
            word-wrap: break-word;
            background-color: rgba(255, 255, 255, 0.7);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);

           
        }

        th {
            font-size: 1.1em;
            background-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
        }

        td {
            font-size: 1em;
            background-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            
            background-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
            text-decoration: none;
            border-radius: 5px;
        }

        a:hover {
            background-color: #00486a;
        }
        .button {
        font-weight: bold;
        margin-bottom: 50px;
        background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
        color: #FFFFFF;
        padding: 15px 20px; 
        border-radius: 25px;
        font-size: 1rem;
        text-decoration: none;
        transition: background-color 0.3s ease;
        display: inline-block; 
        }
    
      .button-container {
        text-align: center; 
        margin: 20px 0; 
       }

       .button:hover{
        background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
       }

        @media (max-width: 600px) {
            table {
                width: 100%;
            }

            th, td {
                padding: 10px;
            }

            th, td {
                font-size: 0.9em;
            }

            h1 {
                font-size: 1.5em;
            }

            a {
                font-size: 0.9em;
                padding: 8px 15px;
            }
        }
    </style>
</head>
<body>
   
    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Marks</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo htmlspecialchars($row['marks']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <div class="button-container">
    <a class="button" href="studentpanel.php">Back to Profile</a>
</div>
</body>
</html>

