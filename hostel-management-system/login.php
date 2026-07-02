<?php
session_start();
include 'includes/db.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM students WHERE email='$email' AND password='$password'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['student_id'] = $row['id'];
        $_SESSION['student_name'] = $row['name'];

        header("Location: student/dashboard.php");

    } else {
        echo "Invalid Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex items-center justify-center min-h-screen">

<form method="POST" class="bg-white p-8 rounded-xl shadow-lg w-96">

<h2 class="text-2xl font-bold mb-5 text-center">Student Login</h2>

<input type="email" name="email" placeholder="Email" class="w-full border p-3 mb-3 rounded">

<input type="password" name="password" placeholder="Password" class="w-full border p-3 mb-3 rounded">

<button type="submit" name="login" class="bg-blue-600 text-white w-full py-3 rounded">Login</button>

</form>

</div>

</body>
</html>