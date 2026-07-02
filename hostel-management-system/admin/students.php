<?php
include ('admin_auth.php');
include ('../includes/db.php');

/* ADD STUDENT */

if(isset($_POST['add_student'])){

    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $password   = md5($_POST['password']);
    $phone      = $_POST['phone'];
    $department = $_POST['department'];
    $room_no    = $_POST['room_no'];

    mysqli_query($conn,

    "INSERT INTO students
    (name,email,password,phone,department,room_no)

    VALUES
    ('$name','$email','$password','$phone','$department','$room_no')");
}

/* DELETE STUDENT */

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM students WHERE id='$id'");

    header("Location: students.php");
    exit();
}

/* UPDATE STUDENT */

if(isset($_POST['update_student'])){

    $id         = $_POST['id'];
    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $department = $_POST['department'];
    $room_no    = $_POST['room_no'];

    mysqli_query($conn,

    "UPDATE students SET

    name='$name',
    email='$email',
    phone='$phone',
    department='$department',
    room_no='$room_no'

    WHERE id='$id'");
}

/* EDIT STUDENT */

$editData = null;

if(isset($_GET['edit'])){

    $edit_id = $_GET['edit'];

    $editQuery = mysqli_query($conn,

    "SELECT * FROM students
    WHERE id='$edit_id'");

    $editData = mysqli_fetch_assoc($editQuery);
}

/* TOTAL STUDENTS */

$studentCount = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM students")
);

/* GET STUDENTS */

$students = mysqli_query($conn,

"SELECT * FROM students
ORDER BY id DESC");
?>

<?php include '../includes/header.php'; ?>

<div class="flex">

    <!-- SIDEBAR -->

    <div class="w-64 bg-gray-900 min-h-screen text-white p-6">

        <h2 class="text-3xl font-bold mb-10">
            Admin Panel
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
                <a href="students.php"
                   class="block bg-blue-600 px-4 py-3 rounded-lg">

                    <i class="fa fa-users mr-2"></i>
                    Students

                </a>
            </li>

            <li>
                <a href="rooms.php"
                   class="block hover:bg-gray-700 px-4 py-3 rounded-lg">

                    <i class="fa fa-bed mr-2"></i>
                    Rooms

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
                   class="block hover:bg-gray-700 px-4 py-3 rounded-lg">

                    <i class="fa fa-bullhorn mr-2"></i>
                    Notices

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
                    Student Management
                </h1>

                <p class="text-gray-500 mt-2">
                    Manage all hostel students and room assignments
                </p>

            </div>

            <div class="flex items-center gap-5">

                <!-- TOTAL STUDENTS -->

                <div class="bg-blue-100 text-blue-700 px-6 py-4 rounded-2xl">

                    <div class="flex items-center gap-3">

                        <i class="fa fa-users text-2xl"></i>

                        <div>

                            <p class="text-sm">
                                Total Students
                            </p>

                            <h2 class="text-2xl font-bold">
                                <?php echo $studentCount; ?>
                            </h2>

                        </div>

                    </div>

                </div>

                <!-- ADMIN -->

                <div class="bg-gray-900 text-white px-5 py-4 rounded-2xl">

                    <i class="fa fa-user-shield mr-2"></i>

                    Admin

                </div>

            </div>

        </div>

        <!-- PAGE CONTENT -->

        <div class="p-10">

            <!-- ADD / EDIT FORM -->

            <div class="bg-white p-8 rounded-2xl shadow mb-10">

                <h2 class="text-2xl font-bold mb-6">

                    <?php
                    if($editData){
                        echo "Edit Student";
                    }else{
                        echo "Add New Student";
                    }
                    ?>

                </h2>

                <form method="POST">

                    <?php if($editData){ ?>

                    <input type="hidden"
                           name="id"
                           value="<?php echo $editData['id']; ?>">

                    <?php } ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- NAME -->

                        <div>

                            <label class="font-semibold">
                                Student Name
                            </label>

                            <input type="text"
                                   name="name"

                                   value="<?php
                                   echo $editData['name'] ?? '';
                                   ?>"

                                   class="w-full border p-3 rounded-lg mt-2"
                                   required>

                        </div>

                        <!-- EMAIL -->

                        <div>

                            <label class="font-semibold">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"

                                   value="<?php
                                   echo $editData['email'] ?? '';
                                   ?>"

                                   class="w-full border p-3 rounded-lg mt-2"
                                   required>

                        </div>

                        <!-- PASSWORD -->

                        <?php if(!$editData){ ?>

                        <div>

                            <label class="font-semibold">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="w-full border p-3 rounded-lg mt-2"
                                   required>

                        </div>

                        <?php } ?>

                        <!-- PHONE -->

                        <div>

                            <label class="font-semibold">
                                Phone Number
                            </label>

                            <input type="text"
                                   name="phone"

                                   value="<?php
                                   echo $editData['phone'] ?? '';
                                   ?>"

                                   class="w-full border p-3 rounded-lg mt-2">

                        </div>

                        <!-- DEPARTMENT -->

                        <div>

                            <label class="font-semibold">
                                Department
                            </label>

                            <input type="text"
                                   name="department"

                                   value="<?php
                                   echo $editData['department'] ?? '';
                                   ?>"

                                   class="w-full border p-3 rounded-lg mt-2">

                        </div>

                        <!-- ROOM -->

                        <div>

                            <label class="font-semibold">
                                Room Number
                            </label>

                            <input type="text"
                                   name="room_no"

                                   value="<?php
                                   echo $editData['room_no'] ?? '';
                                   ?>"

                                   class="w-full border p-3 rounded-lg mt-2">

                        </div>

                    </div>

                    <!-- BUTTON -->

                    <div class="mt-6">

                        <?php if($editData){ ?>

                        <button type="submit"
                                name="update_student"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">

                            Update Student

                        </button>

                        <?php } else { ?>

                        <button type="submit"
                                name="add_student"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                            Add Student

                        </button>

                        <?php } ?>

                    </div>

                </form>

            </div>

            <!-- STUDENT TABLE -->

            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <table class="w-full">

                    <tr class="bg-gray-100">

                        <th class="p-5 text-left">
                            Name
                        </th>

                        <th class="p-5 text-left">
                            Email
                        </th>

                        <th class="p-5 text-left">
                            Phone
                        </th>

                        <th class="p-5 text-left">
                            Department
                        </th>

                        <th class="p-5 text-left">
                            Room
                        </th>

                        <th class="p-5 text-left">
                            Action
                        </th>

                    </tr>

                    <?php while($row = mysqli_fetch_assoc($students)){ ?>

                    <tr class="border-b hover:bg-gray-50 transition">

                        <td class="p-5 font-semibold">
                            <?php echo $row['name']; ?>
                        </td>

                        <td class="p-5">
                            <?php echo $row['email']; ?>
                        </td>

                        <td class="p-5">
                            <?php echo $row['phone']; ?>
                        </td>

                        <td class="p-5">
                            <?php echo $row['department']; ?>
                        </td>

                        <td class="p-5">

                            <?php
                            if($row['room_no']){
                                echo $row['room_no'];
                            }else{
                                echo '<span class="text-red-500">Not Assigned</span>';
                            }
                            ?>

                        </td>

                        <td class="p-5 flex gap-3">

                            <a href="?edit=<?php echo $row['id']; ?>"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                                <i class="fa fa-edit mr-1"></i>
                                Edit

                            </a>

                            <a href="?delete=<?php echo $row['id']; ?>"
                               onclick="return confirm('Are you sure?')"
                               class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

                                <i class="fa fa-trash mr-1"></i>
                                Delete

                            </a>

                        </td>

                    </tr>

                    <?php } ?>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>