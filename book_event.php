<?php
session_start();
include 'includes/db.php';

$user_id = $_SESSION['user_id'];
$event_id = $_GET['id'];

$sql = "INSERT INTO bookings(user_id, event_id)
        VALUES('$user_id','$event_id')";

if(mysqli_query($conn, $sql)){
    echo "Event Booked Successfully";
}else{
    echo "Booking Failed";
}
?>

<br><br>

<a href="events.php">
    <button>Back</button>
</a>