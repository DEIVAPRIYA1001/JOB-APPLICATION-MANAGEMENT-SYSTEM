<!DOCTYPE html>
<html>
<head>
    <title>Search Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Search Applicants</h2>

<?php
include 'connection.php';
$titleErr = "";
$title = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $valid = true;

    if (empty($title)) {
        $titleErr = "Title should not be empty.";
        $valid = false;
    }

    if ($valid) {
        $sql = "SELECT * FROM app_mgmt WHERE title='$title'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            echo "<table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Title</th>
                        <th>Email</th>
                        <th>Status</th>
                    </tr>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['title']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['status']}</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No results found.</p>";
        }
    }
}
?>
<br><br>
<form method="post" action="">
    Title: <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>">
    <span style="color:red;"><?php echo $titleErr; ?></span><br>
    <center><input type="submit" value="Search"></center>
</form>

<br>
<center><a href="read.php">Back to List</a></center>
</div>
</body>
</html>
