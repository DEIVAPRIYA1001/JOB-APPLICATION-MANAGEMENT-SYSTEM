<!DOCTYPE html>
<html>
<head>
    <title>View Registrations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Applied Participants</h2>

<?php
include 'connection.php';
$sql = "SELECT * FROM app_mgmt";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Title</th>
                <th>Email</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['title']}</td>
                <td>{$row['email']}</td>
                <td>{$row['status']}</td>
                <td>
                    <a href='update.php?id={$row['id']}'>Edit</a> 
                    <a href='delete.php?id={$row['id']}' class='delete' onclick=\"return confirm('Are you sure?');\">Delete</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No registrations found.</p>";
}
mysqli_close($conn);
?>

<br>
<center>
<a href="insert.php">Add New Registration</a> 
</center>
<br><br>
<center>
<h3>Search by Job Title</h3>

<a href="search.php">Search Applicants</a>
</center>
</div>
</body>
</html>
