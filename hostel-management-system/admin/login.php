<?php
session_start();
include ('../includes/db.php');

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM admins
              WHERE username='$username'
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $admin = mysqli_fetch_assoc($result);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        header("Location: dashboard.php");
        exit();

    }else{

        $error = "Invalid Username or Password";

    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100">

<div class="flex items-center justify-center min-h-screen">

<form method="POST"
      class="bg-white p-8 rounded-2xl shadow-xl w-96">

<h2 class="text-3xl font-bold text-center mb-6">
Admin Login
</h2>

<?php if(isset($error)){ ?>

<div class="bg-red-100 text-red-600 p-3 rounded mb-4">
    <?php echo $error; ?>
</div>

<?php } ?>

<input type="text"
       name="username"
       placeholder="Username"
       class="w-full border p-3 rounded mb-4"
       required>

<input type="password"
       name="password"
       placeholder="Password"
       class="w-full border p-3 rounded mb-4"
       required>

<button type="submit"
        name="login"
        class="bg-blue-600 hover:bg-blue-700 text-white w-full py-3 rounded-lg">

Login

</button>

</form>

</div>

</body>
</html>