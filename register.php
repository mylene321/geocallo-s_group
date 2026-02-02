<?php
session_start();

$message = "";
$full_name = $student_id = $email = $username = $user_role = $department = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name  = trim($_POST['full_name']);
    $student_id = trim($_POST['student_id']);
    $email      = trim($_POST['email']);
    $username   = trim($_POST['username']);
    $password   = $_POST['password'];
    $user_role  = $_POST['role'];
    $department = trim($_POST['department']);
    $account_status = "Pending";

    if ($full_name && $email && $username && $password && $user_role && $department) {

        $conn = new mysqli("localhost", "root", "", "wbtas");
        if ($conn->connect_error) {
            die("connection failed");
        }

        $stmt = $conn->prepare("SELECT email FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "email already exists.";
        } else {

            $stmt->close();
            $stmt = $conn->prepare("SELECT username FROM users WHERE username=?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $message = "username already exists.";
            } else {

                $hashed = password_hash($password, PASSWORD_DEFAULT);

                $stmt->close();
                $insert = $conn->prepare(
                    "INSERT INTO users
                    (full_name, student_id, email, username, password, user_role, department, account_status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                );

                $insert->bind_param(
                    "ssssssss",
                    $full_name,
                    $student_id,
                    $email,
                    $username,
                    $hashed,
                    $user_role,
                    $department,
                    $account_status
                );

                if ($insert->execute()) {
                    $message = " registration successful! wait for admin approval.";
                    echo "<script>
                        setTimeout(function(){
                            window.location.href='login.php';
                        }, 2500);
                    </script>";
                } else {
                    $message = "⚠️ registration failed.";
                }

                $insert->close();
            }
        }

        $conn->close();

    } else {
        $message = "all fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Web-Based Thesis Archiving System</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>

<div class="container">
    <h2>Register</h2>
    <?php if (!empty($message)) : ?>
        <div class="message <?php echo (strpos($message, '') !== false) ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="post">

        <input type="text" name="full_name" placeholder="full name" required>

        <input type="text" name="student_id" placeholder="student id (required )" >

        <input type="email" name="email" placeholder="email" required>

        <input type="text" name="username" placeholder="username" required>

        <input type="password" name="password" placeholder="password" required>

        <select name="role" required>
            <option value="">select role</option>
            <option value="student">student</option>
            <option value="faculty">faculty</option>
            <option value="admin">admin</option>
        </select>

        <select name="department" required>
            <option value="">select department</option>
            <option value="BSIT">BSIT</option>
            <option value="EDUC">EDUC</option>
            <option value="CRIME">CRIME</option>
             <option value="BSN">BSN</option>
              <option value="BSBA">BSBA</option>
        </select>
        <button type="submit">register</button>

    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

</body>
</html>
