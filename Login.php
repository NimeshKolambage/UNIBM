<?php

session_start();
require 'connection.php';


if (isset($_POST["btnlogin"])) {
    $uname = isset($_POST["uname"]) ? $_POST["uname"] : '';
    $pass = isset($_POST["pass"]) ? $_POST["pass"] : '';

    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }


    $query = "SELECT * FROM adminlogin WHERE UserName='$uname'";
    $result = mysqli_query($connection, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    
  
       
        if (password_verify($pass, $row['Password'])) {
         
            $_SESSION["Username"] = $uname;
            $_SESSION["UserID"] = $row['AID'];
            $_SESSION["time"] = time();
    
            header("Location: adminpanel.php");
            exit();
        } else {
            echo "<script>alert('Invalid password')</script>";
        }
    } else {
        echo "<script>alert('Invalid username or query error')</script>";
    }
    
   
    $querylec = "SELECT * FROM lecture WHERE LID='$uname'";
    $result1 = mysqli_query($connection, $querylec);
    $row1 = mysqli_fetch_assoc($result1);

    if ($row1) {
        if (password_verify($pass, $row1['password'])) {
            $_SESSION["Username"] = $uname;
            $_SESSION["UserLID"] = $row1['LID'];
            $_SESSION["time"] = time();

            header("Location: lecpanel.php");
            exit();
        } else {
            echo "<script>alert('Invalid password')</script>";
        }
    } else {
        echo "<script>alert('Invalid username')</script>";
    }

    
    $querygettable = "SHOW TABLES LIKE 'gadse%'"; 
    $resultname = mysqli_query($connection, $querygettable);

    $bidArray = [];
    if ($resultname) {
        while ($rowname = mysqli_fetch_array($resultname)) {
           
            $bidArray[] = $rowname[0];
        }
    }

   
    $studentFound = false;
    foreach ($bidArray as $table) {
        $queryStudent = "SELECT * FROM `$table` WHERE SID='$uname'";
        $resultStudent = mysqli_query($connection, $queryStudent);
        $studentRow = mysqli_fetch_assoc($resultStudent);

        if ($studentRow) {
            if (password_verify($pass, $studentRow['Password'])) {
                $_SESSION["Username"] = $uname;
                $_SESSION["UserSID"] = $studentRow['SID'];
                $_SESSION["UserTable"] = $table; 
                $_SESSION["time"] = time();

                header("Location: studentpanel.php");
                exit();
            } else {
                echo "<script>alert('Invalid password')</script>";
            }

            $studentFound = true;
            break;
        }
    }

    if (!$studentFound) {
        echo "<script>alert('Invalid username')</script>";
    }

    mysqli_close($connection);
}
?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UNIBM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <style>
      
      body {
          font-family: "Poppins", sans-serif;
          background-position: center;
          background-repeat: no-repeat;
          background-image: url('indeximage/loginbg.jpg');
          background-size:cover;
         
      }
      
      @media only screen and (max-width: 768px) {
          body {
              background-image: url('indeximage/loginbg.jpg');
              background-size: cover;
              background-position: center;
              background-repeat: no-repeat;
          }
      }
      
      @media only screen and (max-width: 480px) {
          body {
              background-image: url('indeximage/loginbg.jpg');
              background-size: cover;
              background-position: center;
              background-repeat: no-repeat;
          }
      }
      
      .wrapper {
          max-width: 420px;
          margin: 150px auto;
          padding: 30px 40px;
          color: #ffffff;
          border-radius: 10px;
          background-color: rgba(200, 200, 200, 0.8);
          box-shadow: 0 5px 10px rgba(0, 0, 0, 0.3), 0 15px 30px rgba(0, 0, 0, 0.2);
           font-family: 'Poppins', sans-serif;
      }
      
      @media only screen and (max-width: 768px) {
          .wrapper {
              max-width: 80%;
              margin: 150px auto;
              padding: 20px 30px;
            
          }
      }
      
      @media only screen and (max-width: 480px) {
          .wrapper {
              max-width: 90%;
              margin: 100px auto;
            
          }
      }
      
     .wrapper h1 {
         font-size: 36px;
         text-align: center;
         margin-bottom: 20px;
         
       color: black;
     }
     
     .wrapper .input-box {
         position: relative;
         width: 100%;
         height: 50px;
         margin: 20px 0; 
         color: black;
     }
     
     .input-box input {
         width: 100%;
         height: 100%;
         background: transparent;
         border: none;
         outline: none;
         border: 2px solid black;
         border-radius: 40px;
         padding: 20px 45px 20px 20px; 
         font-size: 16px; 
         box-sizing: border-box; 
         color: black;
     }
     
     .input-box input::placeholder {
         color: black;
     }
     
     .input-box .icon {
         position: absolute;
         right: 20px;
         top: 50%;
         transform: translateY(-50%);
         font-size: 20px;
         color: black;
     }
     
     .remember-forgot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px; 
    }
    
    .remember-forgot label {
        font-size: 14.5px;
        color: black;
        margin: 15px 15px;
    }
    
    .remember-forgot label input {
        accent-color: black;
        margin-right: 40px;
    }
    
    .remember-forgot a {
      
        text-decoration:none;
        color: darkred;
    }
    
    .remember-forgot a:hover {
        color: red;
        text-decoration: underline; 
    }
    
     
     .wrapper button {
         width: 100%;
         height: 40px;
         margin-top: 20px;
         border-radius: 50px;
         border: none;
         outline: none;
         background: linear-gradient(45deg, #098dc1 0%, #003976 100%);
         font-size: 19px;
         font-weight: 500;
         color: #eee;
         position: relative;
         cursor: pointer;
         z-index: 1;
         overflow: hidden;
     }
     
     .wrapper button::before{
         content: "";
         position: absolute;
         left: 0;
         top: 0%;
         height: 100%;
         width: 00%;
         background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
     
         transition: .5s ease;
         z-index: -1;
     }
     
     .wrapper button:hover {
         color: #eee;
     }
     .wrapper button:hover:before{
         width: 100%;
         }
     
     .register-link {
         text-align: center;
         margin-top: 10px;
         font-size: 14.5px;
     }
     
     .register-link p {
         font-size: 14px;
         color: #ccc; 
     }
     
     .register-link a {
         color: black;
         text-decoration: none;
     }
     
     .register-link a:hover {
         text-decoration: underline;
     }
     
         </style>
     </head>
     <body>
         
     <div class='wrapper'>     
     <form action="#" method="POST">
     
            <h1>Login</h1>
            <div class='input-box'>
                <input type="text" placeholder='Username' name="uname" required/>
                <FaUserAlt  class='icon'/>
            </div>
            <div class='input-box'>
                <input type="password" placeholder='Password' name="pass" required/>
                <FaLock class='icon' />
           
            </div>
            <div class='remember-forgot'>
             
                <a href="forgotpassword.php"> Forgot Password ?</a>
            </div>
           
               <button type='submit' name="btnlogin">Login</button>     
        
     </form>
     </div>
     
     </body>
</html>