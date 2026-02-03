<?php
session_start();
require 'connection.php';

//download file
if (!isset($_SESSION['UserLID'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['rid'])) {
    $rid = $_GET['rid'];

    
    $query = "SELECT report FROM report WHERE RID='$rid' AND LID='" . $_SESSION['UserLID'] . "'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $filePath = $row['report'];

        
        if (file_exists($filePath)) {
          
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filePath));
            readfile($filePath);

           
            unlink($filePath);


            
            $query_delete = "DELETE FROM report WHERE RID='$rid'";
            mysqli_query($connection, $query_delete);

            exit;
        } else {
            echo "File not found.";
        }
    } else {
        echo "No report found or access denied.";
    }
} else {
    echo "No report ID provided.";
}

mysqli_close($connection);
?>
