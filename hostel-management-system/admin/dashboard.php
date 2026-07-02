<?php
include ('admin_auth.php');
include ('../includes/db.php');

$studentCount = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM students")
);

$roomCount = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM rooms")
);

$paymentCount = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM payments")
);

$complaintCount = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM complaints")
);

$noticeCount = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM notices")
);

$recentStudents = mysqli_query($conn,
"SELECT * FROM students ORDER BY id DESC LIMIT 5");

$recentComplaints = mysqli_query($conn,
"SELECT complaints.*, students.name
FROM complaints
JOIN students
ON complaints.student_id = students.id
ORDER BY complaints.id DESC LIMIT 5");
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
                   class="block bg-blue-600 px-4 py-3 rounded-lg">

                    <i class="fa fa-home mr-2"></i>
                    Dashboard

                </a>
            </li>

            <li>
                <a href="students.php"
                   class="block hover:bg-gray-700 px-4 py-3 rounded-lg">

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

    <div class="flex-1 p-10">

        <!-- TOP -->

        <div class="flex justify-between items-center mb-10">

            <div>

                <h1 class="text-4xl font-bold">
                    Welcome Admin
                </h1>

                <p class="text-gray-500 mt-2">
                    Sahin Hostel Management Dashboard
                </p>

            </div>

        </div>

        <!-- STATISTICS -->

        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-10">

            <div class="bg-white p-6 rounded-2xl shadow">

                <div class="flex justify-between items-center">

                    <div>
                        <h2 class="text-lg font-bold">
                            Students
                        </h2>

                        <p class="text-5xl text-blue-600 mt-4">
                            <?php echo $studentCount; ?>
                        </p>
                    </div>

                    <i class="fa fa-users text-5xl text-blue-500"></i>

                </div>

            </div>

            <div class="bg-white p-6 rounded-2xl shadow">

                <div class="flex justify-between items-center">

                    <div>
                        <h2 class="text-lg font-bold">
                            Rooms
                        </h2>

                        <p class="text-5xl text-green-600 mt-4">
                            <?php echo $roomCount; ?>
                        </p>
                    </div>

                    <i class="fa fa-bed text-5xl text-green-500"></i>

                </div>

            </div>

            <div class="bg-white p-6 rounded-2xl shadow">

                <div class="flex justify-between items-center">

                    <div>
                        <h2 class="text-lg font-bold">
                            Payments
                        </h2>

                        <p class="text-5xl text-yellow-500 mt-4">
                            <?php echo $paymentCount; ?>
                        </p>
                    </div>

                    <i class="fa fa-money-bill text-5xl text-yellow-500"></i>

                </div>

            </div>

            <div class="bg-white p-6 rounded-2xl shadow">

                <div class="flex justify-between items-center">

                    <div>
                        <h2 class="text-lg font-bold">
                            Complaints
                        </h2>

                        <p class="text-5xl text-red-500 mt-4">
                            <?php echo $complaintCount; ?>
                        </p>
                    </div>

                    <i class="fa fa-exclamation-circle text-5xl text-red-500"></i>

                </div>

            </div>

            <div class="bg-white p-6 rounded-2xl shadow">

                <div class="flex justify-between items-center">

                    <div>
                        <h2 class="text-lg font-bold">
                            Notices
                        </h2>

                        <p class="text-5xl text-purple-500 mt-4">
                            <?php echo $noticeCount; ?>
                        </p>
                    </div>

                    <i class="fa fa-bullhorn text-5xl text-purple-500"></i>

                </div>

            </div>

        </div>

        <!-- RECENT STUDENTS -->

        <div class="bg-white rounded-2xl shadow p-6 mb-10">

            <h2 class="text-2xl font-bold mb-6">
                Recent Students
            </h2>

            <table class="w-full">

                <tr class="bg-gray-100">

                    <th class="p-4 text-left">Name</th>
                    <th class="p-4 text-left">Email</th>
                    <th class="p-4 text-left">Department</th>

                </tr>

                <?php while($student = mysqli_fetch_assoc($recentStudents)){ ?>

                <tr class="border-b">

                    <td class="p-4">
                        <?php echo $student['name']; ?>
                    </td>

                    <td class="p-4">
                        <?php echo $student['email']; ?>
                    </td>

                    <td class="p-4">
                        <?php echo $student['department']; ?>
                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

        <!-- RECENT COMPLAINTS -->

        <div class="bg-white rounded-2xl shadow p-6">

            <h2 class="text-2xl font-bold mb-6">
                Recent Complaints
            </h2>

            <table class="w-full">

                <tr class="bg-gray-100">

                    <th class="p-4 text-left">Student</th>
                    <th class="p-4 text-left">Complaint</th>
                    <th class="p-4 text-left">Status</th>

                </tr>

                <?php while($complaint = mysqli_fetch_assoc($recentComplaints)){ ?>

                <tr class="border-b">

                    <td class="p-4">
                        <?php echo $complaint['name']; ?>
                    </td>

                    <td class="p-4">
                        <?php echo $complaint['complaint']; ?>
                    </td>

                    <td class="p-4">

                        <?php
                        if($complaint['status'] == 'Pending'){
                            echo '<span class="bg-red-100 text-red-600 px-3 py-1 rounded-full">Pending</span>';
                        } else {
                            echo '<span class="bg-green-100 text-green-600 px-3 py-1 rounded-full">Solved</span>';
                        }
                        ?>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>