<!DOCTYPE html>
<html>
<head>
    <title>Application Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Job Application Form</h2>

<?php
$nameErr = $titleErr = $statusErr = $emailErr = "";
$name = $title = $status = $email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'connection.php';

    $name = trim($_POST['name']);
    $title = trim($_POST['title']);
    $status = trim($_POST['status']);
    $email = trim($_POST['email']);

    $valid = true;

    if (empty($name)) {
        $nameErr = "Full Name should not be empty.";
        $valid = false;
    } elseif (!preg_match("/^[a-zA-Z ]{3,}+$/", $name)) {
        $nameErr = "Full Name should contain at least 3 letters.";
        $valid = false;
    }

    if (empty($title)) {
        $titleErr = "Title should not be empty.";
        $valid = false;
    }

    if (empty($status)) {
        $statusErr = "Please select a status.";
        $valid = false;
    }

    if (empty($email)) {
        $emailErr = "Email should not be empty.";
        $valid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format.";
        $valid = false;
    }

    if ($valid) {
        $sql = "INSERT INTO app_mgmt (name, title, email, status)
                VALUES ('$name', '$title', '$email', '$status')";
        if (mysqli_query($conn, $sql)) {
            echo "<p style='color:blue; text-align:center;'>Registration successful!</p>";
            $name = $title = $status = $email = "";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    mysqli_close($conn);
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

    <input type="submit" value="Register">
</form>

<br>
<center>
<a href="read.php">View All Registrations</a>
</center>
</div>
</body>
</html>
