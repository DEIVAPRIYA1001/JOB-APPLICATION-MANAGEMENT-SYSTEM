<!DOCTYPE html>
<html>
<head>
    <title>Update Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Update Applicants</h2>

<?php
include 'connection.php';
$id = $_GET['id'] ?? null;

$nameErr = $titleErr = $statusErr = $emailErr = "";

if ($id) {
    $sql = "SELECT * FROM app_mgmt WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        echo "<p>Record not found.</p>";
        exit;
    }

    $name = $row['name'];
    $title = $row['title'];
    $email = $row['email'];
    $status = $row['status'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = trim($_POST['name']);
        $title = trim($_POST['title']);
        $email = trim($_POST['email']);
        $status = trim($_POST['status']);

        $valid = true;

        if (empty($name)) {
            $nameErr = "Full Name should not be empty.";
            $valid = false;
        }

        if (empty($title)) {
            $titleErr = "Title should not be empty.";
            $valid = false;
        }

        if (empty($email)) {
            $emailErr = "Email should not be empty.";
            $valid = false;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format.";
            $valid = false;
        }

        if (empty($status)) {
            $statusErr = "Please select a status.";
            $valid = false;
        }

        if ($valid) {
            $sql = "UPDATE app_mgmt SET name='$name', title='$title', email='$email', status='$status' WHERE id=$id";
            if (mysqli_query($conn, $sql)) {
                echo "<p style='color:blue; text-align:center;'>Record updated successfully!</p>";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    }
} else {
    echo "<p>Invalid request.</p>";
    exit;
}
?>

<form method="post" action="">
    Full Name: <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
    <span style="color:red;"><?php echo $nameErr; ?></span><br>

    Title: <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>">
    <span style="color:red;"><?php echo $titleErr; ?></span><br>

    Email: <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
    <span style="color:red;"><?php echo $emailErr; ?></span><br>

    Status:
    <select name="status">
        <option value="">Select status</option>
        <option value="Applied" <?php if($status=="Applied") echo "selected"; ?>>Applied</option>
        <option value="Short listed" <?php if($status=="Short listed") echo "selected"; ?>>Short listed</option>
        <option value="Hired" <?php if($status=="Hired") echo "selected"; ?>>Hired</option>
        <option value="Rejected" <?php if($status=="Rejected") echo "selected"; ?>>Rejected</option>
    </select>
    <span style="color:red;"><?php echo $statusErr; ?></span><br>

    <input type="submit" value="Update">
</form>

<br>
<center><a href="read.php">Back to List</a></center>
</div>
</body>
</html>
