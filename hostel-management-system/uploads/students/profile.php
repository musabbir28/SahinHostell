<?php
include('student_auth.php');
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

<div class="flex">

    <!-- SIDEBAR -->

    <div class="w-64 bg-gray-900 min-h-screen text-white p-6">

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

            <div class="flex gap-4 flex-wrap">

                <div class="bg-blue-100 text-blue-700 px-5 py-4 rounded-2xl">

                    <p>Payments</p>

                    <h2 class="text-2xl font-bold">

                        <?php echo $paymentCount; ?>

                    </h2>

                </div>

                <div class="bg-red-100 text-red-700 px-5 py-4 rounded-2xl">

                    <p>Complaints</p>

                    <h2 class="text-2xl font-bold">

                        <?php echo $complaintCount; ?>

                    </h2>

                </div>

                <div class="bg-green-100 text-green-700 px-5 py-4 rounded-2xl">

                    <p>Room</p>

                    <h2 class="text-2xl font-bold">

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

<?php include '../includes/footer.php'; ?>