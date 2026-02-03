<?php
session_start();
require 'connection.php';


if (!isset($_SESSION['UserSID']) || !isset($_SESSION['UserTable'])) {
    header("Location: login.php");
    exit();
}

$studentID = mysqli_real_escape_string($connection, $_SESSION['UserSID']);
$table = mysqli_real_escape_string($connection, $_SESSION['UserTable']); 



$query_leader = "SELECT Email FROM $table WHERE SID='$studentID'";
$result_leader = mysqli_query($connection, $query_leader);
if (!$result_leader) {
    die('Error executing query: ' . mysqli_error($connection));
}
$row_leader = mysqli_fetch_assoc($result_leader);
$leaderEmail = $row_leader['Email'];

mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIBM</title>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-image: url('panelimage/studentbg2.jpg'); 
            background-position: center;
            background-repeat: no-repeat;
            background-size:cover; 
            display: flex;
            justify-content: center;
            align-items: center;
            height:94.6vh;
            margin: 0;
            padding: 20px;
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

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #007bff;
        }

        form {
          
            padding: 20px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.7);
            box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
            max-width: 400px;
            width: 100%;
            box-sizing: border-box;
        }

        form{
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
            font-weight: bold;
            margin-bottom: 10px;
            display: block;
            color: #333;
        }

        textarea, input[type="email"] {
            font-size: 1rem;
            padding: 10px;
            margin-bottom: 20px;
            width: 100%;
            box-sizing: border-box;
            border-radius: 5px;
            border: 1px solid #ccc;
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
        .button {
            background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
            color: white;
            border: none;
            padding: 12px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            width: 93%;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
        }

        a {
            display: block;
            margin-top: 20px;
            text-align: center;
            
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

      

        @media (max-width: 480px) {
            form {
                padding: 15px;
            }

            button {
                font-size: 0.9rem;
                padding: 10px;
            }

            label, textarea, input[type="email"] {
                font-size: 0.9rem;
            }

            h2 {
                font-size: 1.2rem;
            }

            a {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
   
    <form id="appointmentForm">
        <label for="message">Message:</label>
        <textarea name="message" id="message" required></textarea>
        <label for="to_email">Supervisor Email:</label>
        <input type="email" id="to_email" required>
        <input type="hidden" id="name" value="<?php echo htmlspecialchars($_SESSION['Username']); ?>">
        <input type="hidden" id="from_email" value="<?php echo htmlspecialchars($leaderEmail); ?>">
        <button type="submit">Send Request</button>
        <a class="button" href="studentpanel.php">Back to Panel</a>
    </form>

    <script>
        emailjs.init('xybJ_i1qV33sbYDA7'); 

        document.getElementById('appointmentForm').addEventListener('submit', function(event) {
            event.preventDefault();

            const message = document.getElementById('message').value;
            const toEmail = document.getElementById('to_email').value;
            const name = document.getElementById('name').value;
            const fromEmail = document.getElementById('from_email').value;

            emailjs.send('service_h8z8igb', 'template_lxtdf9v', {
                message: message,
                to_email: toEmail,
                name: name,
                from_email: fromEmail
            }).then(function(response) {
                alert('Request sent successfully!');
                window.location.href = "studentpanel.php";
            }, function(error) {
                alert('Failed to send request. Please try again.');
            });
        });
    </script>

   
</body>
</html>
