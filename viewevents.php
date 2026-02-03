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
$table = mysqli_real_escape_string($connection, $_SESSION['UserTable']);


$query= "SELECT BID from batch where BID='$table'";
$result=mysqli_query($connection,$query);
$batch=mysqli_fetch_assoc($result);

if ($batch) {
    $batch_id = $batch['BID'];

  
    $events_query = "SELECT event_name, event_date FROM events WHERE BID = ? ORDER BY event_date ASC";
    $events_stmt = $connection->prepare($events_query);
    $events_stmt->bind_param('s', $batch_id);
    $events_stmt->execute();
    $events_result = $events_stmt->get_result();

    $events = [];
    while ($row = $events_result->fetch_assoc()) {
        $events[] = [
            'title' => $row['event_name'],
            'start' => $row['event_date']
        ];
    }
} else {
    $events = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIBM</title>
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css' rel='stylesheet' />
   

    <style>
      body {
        font-family: "Poppins", sans-serif;
        font-weight: bold;
        background-image: url('panelimage/studentbg2.jpg');
        margin: 0;
        height:100vh;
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
               
                background-image: url('panelimage/studentbg2.jpg'); 
                background-size: cover; 
                background-position: center;
                background-repeat: no-repeat;
               
               
            }
        }

              h1 {
                  text-align: center;
                  color:black;
                  margin-top: 20px;
                  font-size: 2rem;
              }
              
              #calendar {
                  max-width: 50%; 
                  margin: 20px auto;
                  padding: 0 10px;
                  background-color: #fff;
                  border-radius: 10px;
                  background-color: rgba(255, 255, 255, 0.7);
                  box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
                  transform: scale(0.9);
              }
              
              #calendar {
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

              .fc-daygrid-day.fc-day-today {
                  background-color: #007BFF;
                  color: #fff;
              }
              
              .fc-daygrid-day.fc-day-past .fc-daygrid-day-events {
                  color: #555;
              }
              
              .event-list {
                  max-width: 80%; 
                  margin: 20px auto;
                  padding: 10px;
                  background-color: #fff;
                  border-radius: 10px;
                  background-color: rgba(255, 255, 255, 0.7);
                 box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.25);
                  display: none; 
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
              
              .button-container {
                  text-align: center;
                  margin: 20px 0;
              }
              
              .button:hover{
                  background: linear-gradient(45deg, #066c99 0%, #002a5a 100%); 
              }
              
              @media (max-width: 600px) {
                  h1 {
                      font-size: 1.5rem;
                      margin-top: 15px;
                  }
                  #calendar {
                      max-width: 100%;
                      padding: 0 5px;
                      transform: scale(0.8);
                  }
                  .event-list {
                      max-width: 100%;
                  }
              }
              
   </style>
   </head>
   <body>
                 
    <div id='calendar'></div>
    <div class="event-list" id="event-list">
        <h2>Events on Selected Day</h2>
        <ul id="event-list-ul"></ul>
    </div>

    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js'></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var eventListEl = document.getElementById('event-list');
        var eventListUl = document.getElementById('event-list-ul');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            events: <?php echo json_encode($events); ?>,
            dateClick: function(info) {
                var clickedDate = info.dateStr;
                var events = calendar.getEvents().filter(event => event.startStr === clickedDate);
                
                if (events.length > 0) {
                    eventListUl.innerHTML = '';
                    events.forEach(function(event) {
                        var listItem = document.createElement('li');
                        listItem.textContent = event.title;
                        eventListUl.appendChild(listItem);
                    });
                    eventListEl.style.display = 'block';
                } else {
                    eventListEl.style.display = 'none';
                }
            },
            dayMaxEventRows: true, 
            views: {
                dayGridMonth: {
                    dayMaxEventRows: 3 
                }
            }
        });

        calendar.render();
    });
    </script>

<div class="button-container">
    <a class="button" href="studentpanel.php">Back to Profile</a>
</div>
</body>
</html>
