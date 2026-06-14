<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

if($_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Admin Dashboard</h2>

    <h3>Welcome <?php echo $_SESSION['name']; ?></h3>

    <a href="add_event.php">
        <button>Add Event</button>
    </a>

    <br><br>

    <a href="events.php">
        <button>Manage Events</button>
    </a>

    <br><br>

    <a href="logout.php">
        <button>Logout</button>
    </a>

</div>

</body>
</html>