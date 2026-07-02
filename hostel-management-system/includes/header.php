<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Hostel Management System</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet" href="../assets/css/style.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>

</head>

<body class="bg-gray-100">

<!-- NAVBAR START -->

<nav class="bg-blue-900 text-white shadow-lg">

<div class="container mx-auto px-6 py-4 flex justify-between items-center">

    <div>
        <a href="#" class="text-2xl font-bold">
            Sahin Hostel
        </a>
    </div>

    <div class="flex items-center gap-5">

        <?php if(isset($_SESSION['student_name'])){ ?>

            <span class="font-semibold">
                Welcome,
                <?php echo $_SESSION['student_name']; ?>
            </span>

            <a href="../student/logout.php"
               class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg transition">

               <i class="fa fa-sign-out-alt"></i>
               Logout

            </a>

        <?php } ?>

        <?php if(isset($_SESSION['admin_username'])){ ?>

            <span class="font-semibold">
                Admin:
                <?php echo $_SESSION['admin_username']; ?>
            </span>

            <a href="../admin/logout.php"
               class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg transition">

               <i class="fa fa-sign-out-alt"></i>
               Logout

            </a>

        <?php } ?>

    </div>

</div>

</nav>

<!-- NAVBAR END -->