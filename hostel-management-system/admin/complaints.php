<?php
include ('admin_auth.php');
include ('../includes/db.php');

/* SOLVE COMPLAINT */

if(isset($_GET['solve'])){

    $id = $_GET['solve'];

    mysqli_query($conn,

    "UPDATE complaints SET
    status='Solved'

    WHERE id='$id'");

    header("Location: complaints.php");
    exit();
}

/* DELETE COMPLAINT */

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,

    "DELETE FROM complaints
    WHERE id='$id'");

    header("Location: complaints.php");
    exit();
}

/* TOTAL COMPLAINTS */

$complaintCount = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM complaints")
);

/* PENDING COMPLAINTS */

$pendingCount = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM complaints WHERE status='Pending'")
);

/* SOLVED COMPLAINTS */

$solvedCount = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM complaints WHERE status='Solved'")
);

/* GET COMPLAINTS */

$complaints = mysqli_query($conn,

"SELECT complaints.*, students.name

FROM complaints

JOIN students
ON complaints.student_id = students.id

ORDER BY complaints.id DESC");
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
                   class="block bg-blue-600 px-4 py-3 rounded-lg">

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
                    Complaint Management
                </h1>

                <p class="text-gray-500 mt-2">
                    Manage and solve hostel complaints
                </p>

            </div>

            <div class="flex items-center gap-5">

                <!-- TOTAL -->

                <div class="bg-blue-100 text-blue-700 px-6 py-4 rounded-2xl">

                    <div class="flex items-center gap-3">

                        <i class="fa fa-exclamation-circle text-2xl"></i>

                        <div>

                            <p class="text-sm">
                                Total Complaints
                            </p>

                            <h2 class="text-2xl font-bold">
                                <?php echo $complaintCount; ?>
                            </h2>

                        </div>

                    </div>

                </div>

                <!-- PENDING -->

                <div class="bg-red-100 text-red-700 px-6 py-4 rounded-2xl">

                    <div class="flex items-center gap-3">

                        <i class="fa fa-clock text-2xl"></i>

                        <div>

                            <p class="text-sm">
                                Pending
                            </p>

                            <h2 class="text-2xl font-bold">
                                <?php echo $pendingCount; ?>
                            </h2>

                        </div>

                    </div>

                </div>

                <!-- SOLVED -->

                <div class="bg-green-100 text-green-700 px-6 py-4 rounded-2xl">

                    <div class="flex items-center gap-3">

                        <i class="fa fa-check-circle text-2xl"></i>

                        <div>

                            <p class="text-sm">
                                Solved
                            </p>

                            <h2 class="text-2xl font-bold">
                                <?php echo $solvedCount; ?>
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

            <!-- COMPLAINT TABLE -->

            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <table class="w-full">

                    <tr class="bg-gray-100">

                        <th class="p-5 text-left">
                            Student
                        </th>

                        <th class="p-5 text-left">
                            Complaint
                        </th>

                        <th class="p-5 text-left">
                            Status
                        </th>

                        <th class="p-5 text-left">
                            Action
                        </th>

                    </tr>

                    <?php while($row = mysqli_fetch_assoc($complaints)){ ?>

                    <tr class="border-b hover:bg-gray-50 transition">

                        <td class="p-5 font-semibold">
                            <?php echo $row['name']; ?>
                        </td>

                        <td class="p-5">
                            <?php echo $row['complaint']; ?>
                        </td>

                        <td class="p-5">

                            <?php
                            if($row['status'] == 'Pending'){
                                echo '
                                <span class="bg-red-100 text-red-600 px-4 py-2 rounded-full">
                                    Pending
                                </span>';
                            }else{
                                echo '
                                <span class="bg-green-100 text-green-600 px-4 py-2 rounded-full">
                                    Solved
                                </span>';
                            }
                            ?>

                        </td>

                        <td class="p-5 flex gap-3">

                            <?php if($row['status'] == 'Pending'){ ?>

                            <a href="?solve=<?php echo $row['id']; ?>"
                               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">

                                <i class="fa fa-check mr-1"></i>
                                Solve

                            </a>

                            <?php } ?>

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