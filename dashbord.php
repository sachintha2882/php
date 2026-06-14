<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Welcome <?php echo $_SESSION['name']; ?></h2>

    <a href="events.php">
        <button>View Events</button>
    </a>

    <br><br>

    <a href="logout.php">
        <button>Logout</button>
    </a>

</div>

</body>
</html>