<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit();
}

$message = "";

if(isset($_POST['add_event'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $venue = $_POST['venue'];

    $sql = "INSERT INTO events(title, description, event_date, venue)
            VALUES('$title','$description','$event_date','$venue')";

    if(mysqli_query($conn, $sql)){
        $message = "Event Added Successfully";
    }else{
        $message = "Error Adding Event";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Add Event</h2>

    <?php
    if($message != ""){
        echo "<p>$message</p>";
    }
    ?>

    <form method="POST">

        <input type="text" name="title" placeholder="Event Title" required>

        <textarea name="description" placeholder="Event Description" required></textarea>

        <input type="date" name="event_date" required>

        <input type="text" name="venue" placeholder="Venue" required>

        <button type="submit" name="add_event">
            Add Event
        </button>

    </form>

    <br>

    <a href="admin_dashboard.php">
        <button>Back</button>
    </a>

</div>

</body>
</html>