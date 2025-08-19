<?php
include 'connection.php';
$id = $_GET['id'] ?? null;

if ($id) {
    $sql = "DELETE FROM app_mgmt WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo "<center><h2><p style='color:blue;'>Record deleted successfully!</p></h2></center>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "<p>Invalid request.</p>";
}
mysqli_close($conn);
?>

<center><a href="read.php">Back to List</a></center>
