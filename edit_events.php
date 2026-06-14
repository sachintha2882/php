<?php
session_start();
include 'includes/db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM events WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $venue = $_POST['venue'];

    $sql = "UPDATE events SET
            title='$title',
            description='$description',
            event_date='$event_date',
            venue='$venue'
            WHERE id='$id'";

    mysqli_query($conn, $sql);

    header("Location: events.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Edit Event</h2>

    <form method="POST">

        <input type="text" name="title"
        value="<?php echo $row['title']; ?>" required>

        <textarea name="description" required><?php echo $row['description']; ?></textarea>

        <input type="date" name="event_date"
        value="<?php echo $row['event_date']; ?>" required>

        <input type="text" name="venue"
        value="<?php echo $row['venue']; ?>" required>

        <button type="submit" name="update">
            Update Event
        </button>

    </form>

</div>

</body>
</html>