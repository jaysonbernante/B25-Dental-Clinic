<?php
// ===== DATABASE CONNECTION =====
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dbclinic"; // CHANGE THIS

$connect = new mysqli($host, $user, $pass, $db);

if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}

// ===== INSERT USER =====
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name    = $_POST['first_name'];
    $middle_name   = $_POST['middle_name'];
    $last_name     = $_POST['last_name'];
    $birthday      = $_POST['birthday'];
    $mobile_number = $_POST['mobile_number'];
    $gender        = $_POST['gender'];
    $address       = $_POST['address'];
    $position      = $_POST['position'];
    $email         = $_POST['email'];
    $password      = $_POST['password'];
    $role          = $_POST['role'];

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check duplicate email
    $check = $connect->prepare("SELECT id FROM users_management WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "<p style='color:red;'>Email already exists!</p>";
    } else {

        $stmt = $connect->prepare("
            INSERT INTO users_management 
            (first_name, middle_name, last_name, birthday, mobile_number, gender, address, position, email, password, role, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->bind_param(
            "sssssssssss",
            $first_name,
            $middle_name,
            $last_name,
            $birthday,
            $mobile_number,
            $gender,
            $address,
            $position,
            $email,
            $hashedPassword,
            $role
        );

        if ($stmt->execute()) {
            $message = "<p style='color:green;'>User created successfully!</p>";
        } else {
            $message = "<p style='color:red;'>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }

    $check->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create User</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .box {
            background:white;
            padding:30px;
            border-radius:10px;
            width:350px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }
        input, select {
            width:100%;
            padding:8px;
            margin:5px 0;
        }
        button {
            width:100%;
            padding:10px;
            background:#007bff;
            color:white;
            border:none;
            cursor:pointer;
        }
        button:hover {
            background:#0056b3;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Create User</h3>

    <?php if (!empty($message)) echo $message; ?>

    <form method="POST">

        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="middle_name" placeholder="Middle Name">
        <input type="text" name="last_name" placeholder="Last Name" required>

        <input type="date" name="birthday" required>
        <input type="text" name="mobile_number" placeholder="Mobile Number">

        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <input type="text" name="address" placeholder="Address">
        <input type="text" name="position" placeholder="Position">

        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
            <option value="user">User</option>
        </select>

        <br>
        <button type="submit">Create User</button>

    </form>
</div>

</body>
</html>