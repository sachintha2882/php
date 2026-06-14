<?php
session_start();
include 'includes/db.php';

$result = mysqli_query($conn, "SELECT * FROM events");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Events</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>All Events</h2>

    <?php while($row = mysqli_fetch_assoc($result)){ ?>

        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">

            <h3><?php echo $row['title']; ?></h3>

            <p><?php echo $row['description']; ?></p>

            <p>Date: <?php echo $row['event_date']; ?></p>

            <p>Venue: <?php echo $row['venue']; ?></p>

            <?php if($_SESSION['role'] == 'admin'){ ?>

                <a href="edit_events.php?id=<?php echo $row['id']; ?>">
                    <button>Edit</button>
                </a>

                <a href="delete_event.php?id=<?php echo $row['id']; ?>">
                    <button>Delete</button>
                </a>

            <?php } else { ?>

                <a href="book_event.php?id=<?php echo $row['id']; ?>">
                    <button>Book Event</button>
                </a>

            <?php } ?>

        </div>

    <?php } ?>

</div>

</body>
</html>