<?php
include 'includes/db.php';

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $password = md5($_POST['password']);

    $query = "INSERT INTO students(name,email,phone,department,password)
              VALUES('$name','$email','$phone','$department','$password')";

    mysqli_query($conn, $query);

    echo "Registration Successful";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex items-center justify-center min-h-screen">

<form method="POST" class="bg-white p-8 rounded-xl shadow-lg w-96">

<h2 class="text-2xl font-bold mb-5 text-center">Student Registration</h2>

<input type="text" name="name" placeholder="Full Name" class="w-full border p-3 mb-3 rounded" required>

<input type="email" name="email" placeholder="Email" class="w-full border p-3 mb-3 rounded" required>

<input type="text" name="phone" placeholder="Phone" class="w-full border p-3 mb-3 rounded" required>

<input type="text" name="department" placeholder="Department" class="w-full border p-3 mb-3 rounded" required>

<input type="password" name="password" placeholder="Password" class="w-full border p-3 mb-3 rounded" required>

<button type="submit" name="register" class="bg-green-600 text-white w-full py-3 rounded">Register</button>

</form>

</div>

</body>
</html>
