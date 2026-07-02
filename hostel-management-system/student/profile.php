<?php
include('../includes/auth.php');
include('../includes/db.php');

$student_id = $_SESSION['student_id'];

/* =========================================
GET STUDENT
========================================= */

$studentQuery = mysqli_query($conn,

"SELECT * FROM students
WHERE id='$student_id'");

$student = mysqli_fetch_assoc($studentQuery);

/* =========================================
UPLOAD PHOTO
========================================= */

if(isset($_POST['upload_photo'])){

    $photo = $_FILES['photo']['name'];
    $tmp_name = $_FILES['photo']['tmp_name'];

    if($photo != ''){

        $newName = time() . "_" . $photo;

        move_uploaded_file(

            $tmp_name,

            "../uploads/students/" . $newName
        );

        mysqli_query($conn,

        "UPDATE students
        SET photo='$newName'
        WHERE id='$student_id'");

        header("Location: profile.php");
        exit();
    }
}

/* =========================================
UPDATE PROFILE
========================================= */

if(isset($_POST['update_profile'])){

    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $department = $_POST['department'];

    mysqli_query($conn,

    "UPDATE students SET

    name='$name',
    email='$email',
    phone='$phone',
    department='$department'

    WHERE id='$student_id'");

    header("Location: profile.php");
    exit();
}

/* =========================================
COUNTS
========================================= */

$noticeCount = mysqli_num_rows(

    mysqli_query($conn,

    "SELECT * FROM notices")
);

$paymentCount = mysqli_num_rows(

    mysqli_query($conn,

    "SELECT * FROM payments
    WHERE student_id='$student_id'")
);

$complaintCount = mysqli_num_rows(

    mysqli_query($conn,

    "SELECT * FROM complaints
    WHERE student_id='$student_id'")
);
?>

<?php include '../includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets//css/style.css">
</head>
<body>
    <div class="flex">

    <!-- SIDEBAR -->

    <div class="w-64 bg-blue-900 min-h-screen text-white p-6">

        <h2 class="text-3xl font-bold mb-10">
            Student Panel
        </h2>

        <ul class="space-y-4">

            <li>

                <a href="dashboard.php"
                   class="block hover:bg-gray-700 px-4 py-3 rounded-lg">

                    <i class="fa fa-home mr-2"></i>
                    Dashboard

                </a>

            </li>

            <li>

                <a href="profile.php"
                   class="block bg-blue-600 px-4 py-3 rounded-lg">

                    <i class="fa fa-user mr-2"></i>
                    Profile

                </a>

            </li>

            <li>

                <a href="payments.php"
                   class="block hover:bg-gray-700 px-4 py-3 rounded-lg">

                    <i class="fa fa-money-bill mr-2"></i>
                    Payments

                </a>

            </li>

            <li>

                <a href="complaints.php"
                   class="block hover:bg-gray-700 px-4 py-3 rounded-lg">

                    <i class="fa fa-exclamation-circle mr-2"></i>
                    Complaints

                </a>

            </li>

            <li>

                <a href="notices.php"
                   class="block hover:bg-gray-700 px-4 py-3 rounded-lg flex justify-between items-center">

                    <div>

                        <i class="fa fa-bullhorn mr-2"></i>
                        Notices

                    </div>

                    <?php if($noticeCount > 0){ ?>

                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">

                        <?php echo $noticeCount; ?>

                    </span>

                    <?php } ?>

                </a>

            </li>

            <li>

                <a href="logout.php"
                   class="block bg-red-600 hover:bg-red-700 px-4 py-3 rounded-lg">

                    <i class="fa fa-sign-out-alt mr-2"></i>
                    Logout

                </a>

            </li>

        </ul>

    </div>

    <!-- MAIN CONTENT -->

    <div class="flex-1 bg-gray-100 min-h-screen">

        <!-- HEADER -->

        <div class="bg-white shadow px-10 py-6 flex justify-between items-center">

            <div>

                <h1 class="text-4xl font-bold">
                    My Profile
                </h1>

                <p class="text-gray-500 mt-2">
                    Manage Your Profile Information
                </p>

            </div>

           <!-- STANDARD & SLEEK CARDS -->
            <div class="grid grid-cols-2 sm:flex gap-4 w-full md:w-auto">

                <!-- PAYMENTS -->
                <div class="bg-blue-100/80 text-blue-800 p-4 md:px-6 md:py-4 rounded-xl border border-blue-200/50 shadow-sm flex flex-col justify-center min-w-[110px] md:min-w-[130px]">
                    <p class="text-xs md:text-sm font-semibold opacity-90 uppercase tracking-wider">Payments</p>
                    <h2 class="text-2xl md:text-3xl font-black mt-1">
                        <?php echo $paymentCount; ?>
                    </h2>
                </div>

                <!-- COMPLAINTS -->
                <div class="bg-red-100/80 text-red-800 p-4 md:px-6 md:py-4 rounded-xl border border-red-200/50 shadow-sm flex flex-col justify-center min-w-[110px] md:min-w-[130px]">
                    <p class="text-xs md:text-sm font-semibold opacity-90 uppercase tracking-wider">Complaints</p>
                    <h2 class="text-2xl md:text-3xl font-black mt-1">
                        <?php echo $complaintCount; ?>
                    </h2>
                </div>

                <!-- ROOM -->
                <div class="bg-green-100/80 text-green-800 p-4 md:px-6 md:py-4 rounded-xl border border-green-200/50 shadow-sm flex flex-col justify-center min-w-[110px] md:min-w-[130px] col-span-2 sm:col-span-1">
                    <p class="text-xs md:text-sm font-semibold opacity-90 uppercase tracking-wider">Room</p>
                    <h2 class="text-2xl md:text-3xl font-black mt-1">
                        <?php echo $student['room_no']; ?>
                    </h2>
                </div>

            </div>

        </div>

        <!-- CONTENT -->

        <div class="p-10">

            <!-- PROFILE CARD -->

            <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-10">

                <!-- TOP -->

                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-10 text-white">

                    <div class="flex items-center gap-8">

                        <!-- IMAGE -->

                        <div>

                            <?php
                            if(!empty($student['photo'])){
                            ?>

                            <img src="../uploads/students/<?php echo $student['photo']; ?>"
                                 class="w-40 h-40 rounded-full border-4 border-white object-cover shadow-xl">

                            <?php
                            }else{
                            ?>

                            <div class="w-40 h-40 rounded-full bg-white text-blue-700 flex items-center justify-center text-7xl shadow-xl">

                                <i class="fa fa-user"></i>

                            </div>

                            <?php } ?>

                        </div>

                        <!-- INFO -->

                        <div>

                            <h2 class="text-5xl font-bold">

                                <?php echo $student['name']; ?>

                            </h2>

                            <p class="text-xl mt-3 opacity-90">

                                <?php echo $student['department']; ?>

                            </p>

                            <div class="mt-5 flex gap-3 flex-wrap">

                                <span class="bg-white text-blue-700 px-5 py-2 rounded-full font-semibold">

                                    Room:
                                    <?php echo $student['room_no']; ?>

                                </span>

                                <span class="bg-green-500 px-5 py-2 rounded-full font-semibold">

                                    Active Student

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- BODY -->

                <div class="p-10">

                    <!-- UPLOAD PHOTO -->

                    <form method="POST"
                          enctype="multipart/form-data"
                          class="mb-10">

                        <label class="font-bold text-lg block mb-3">

                            Upload Profile Picture

                        </label>

                        <div class="flex gap-4">

                            <input type="file"
                                   name="photo"
                                   class="border p-3 rounded-lg w-full">

                            <button type="submit"
                                    name="upload_photo"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 rounded-lg">

                                Upload

                            </button>

                        </div>

                    </form>

                    <!-- UPDATE PROFILE -->

                    <form method="POST">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>

                                <label class="font-bold">
                                    Full Name
                                </label>

                                <input type="text"
                                       name="name"
                                       value="<?php echo $student['name']; ?>"
                                       class="w-full border p-4 rounded-xl mt-2"
                                       required>

                            </div>

                            <div>

                                <label class="font-bold">
                                    Email
                                </label>

                                <input type="email"
                                       name="email"
                                       value="<?php echo $student['email']; ?>"
                                       class="w-full border p-4 rounded-xl mt-2"
                                       required>

                            </div>

                            <div>

                                <label class="font-bold">
                                    Phone
                                </label>

                                <input type="text"
                                       name="phone"
                                       value="<?php echo $student['phone']; ?>"
                                       class="w-full border p-4 rounded-xl mt-2">

                            </div>

                            <div>

                                <label class="font-bold">
                                    Department
                                </label>

                                <input type="text"
                                       name="department"
                                       value="<?php echo $student['department']; ?>"
                                       class="w-full border p-4 rounded-xl mt-2">

                            </div>

                        </div>

                        <button type="submit"
                                name="update_profile"
                                class="mt-8 bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-xl text-lg">

                            Update Profile

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
</body>
</html>

<?php include '../includes/footer.php'; ?>