<?php
include('../includes/auth.php');
include('../includes/db.php');

$student_id = $_SESSION['student_id'];

/* =====================================================
GET STUDENT
===================================================== */

$studentQuery = mysqli_query(
    $conn,

    "SELECT * FROM students
WHERE id='$student_id'"
);

$student = mysqli_fetch_assoc($studentQuery);

/* =====================================================
ADD COMPLAINT
===================================================== */

if (isset($_POST['add_complaint'])) {

    $complaint = $_POST['complaint'];

    mysqli_query(
        $conn,

        "INSERT INTO complaints
    (
        student_id,
        complaint,
        status
    )

    VALUES
    (
        '$student_id',
        '$complaint',
        'Pending'
    )"
    );

    $success = "Complaint Submitted Successfully!";
}

/* =====================================================
DELETE COMPLAINT
===================================================== */

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query(
        $conn,

        "DELETE FROM complaints
    WHERE id='$id'
    AND student_id='$student_id'"
    );

    header("Location: complaints.php");
    exit();
}

/* =====================================================
COUNTS
===================================================== */

$noticeCount = mysqli_num_rows(

    mysqli_query(
        $conn,

        "SELECT * FROM notices"
    )
);

$paymentCount = mysqli_num_rows(

    mysqli_query(
        $conn,

        "SELECT * FROM payments
    WHERE student_id='$student_id'"
    )
);

$complaintCount = mysqli_num_rows(

    mysqli_query(
        $conn,

        "SELECT * FROM complaints
    WHERE student_id='$student_id'"
    )
);

/* =====================================================
GET COMPLAINTS
===================================================== */

$complaints = mysqli_query(
    $conn,

    "SELECT * FROM complaints
WHERE student_id='$student_id'
ORDER BY id DESC"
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
                        class="block hover:bg-gray-700 px-4 py-3 rounded-lg">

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
                        class="block bg-blue-600 px-4 py-3 rounded-lg">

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

                        <?php if ($noticeCount > 0) { ?>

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
                        Complaint Management
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Submit Hostel Complaints & Track Status
                    </p>

                </div>

                <div class="grid grid-cols-2 sm:flex gap-4 w-full md:w-auto">

                    <!-- PAYMENTS -->
                    <div class="bg-blue-100/80 text-blue-800 p-4 md:px-5 md:py-4 rounded-xl border border-blue-200/50 shadow-sm flex items-center gap-3.5 min-w-[110px] md:min-w-[140px]">
                        <div class="text-xl md:text-2xl shrink-0 opacity-90">
                            <i class="fa fa-money-bill"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider opacity-80">Payments</p>
                            <h2 class="text-xl md:text-2xl font-black mt-0.5">
                                <?php echo $paymentCount; ?>
                            </h2>
                        </div>
                    </div>

                    <!-- COMPLAINTS -->
                    <div class="bg-red-100/80 text-red-800 p-4 md:px-5 md:py-4 rounded-xl border border-red-200/50 shadow-sm flex items-center gap-3.5 min-w-[110px] md:min-w-[140px]">
                        <div class="text-xl md:text-2xl shrink-0 opacity-90">
                            <i class="fa fa-exclamation-circle"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider opacity-80">Complaints</p>
                            <h2 class="text-xl md:text-2xl font-black mt-0.5">
                                <?php echo $complaintCount; ?>
                            </h2>
                        </div>
                    </div>

                    <!-- ROOM -->
                    <div class="bg-green-100/80 text-green-800 p-4 md:px-5 md:py-4 rounded-xl border border-green-200/50 shadow-sm flex items-center gap-3.5 min-w-[110px] md:min-w-[140px]">
                        <div class="text-xl md:text-2xl shrink-0 opacity-90">
                            <i class="fa fa-bed"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider opacity-80">Room No</p>
                            <h2 class="text-xl md:text-2xl font-black mt-0.5">
                                <?php echo $student['room_no']; ?>
                            </h2>
                        </div>
                    </div>

                    <!-- STUDENT PROFILE -->
                    <div class="bg-gray-900 text-white p-4 md:px-5 md:py-4 rounded-xl shadow-sm flex items-center justify-center gap-2 min-w-[110px] md:min-w-[140px] text-xs md:text-sm font-bold col-span-2 sm:col-span-1 border border-gray-800">
                        <i class="fa fa-user-circle text-lg md:text-xl opacity-90"></i>
                        <span class="truncate"><?php echo $student['name']; ?></span>
                    </div>

                </div>

            </div>

            <!-- CONTENT -->

            <div class="p-10">

                <!-- SUCCESS -->

                <?php if (isset($success)) { ?>

                    <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">

                        <?php echo $success; ?>

                    </div>

                <?php } ?>

                <!-- ADD COMPLAINT -->

                <div class="bg-white rounded-2xl shadow p-8 mb-10">

                    <h2 class="text-3xl font-bold mb-6">
                        Submit New Complaint
                    </h2>

                    <form method="POST">

                        <div>

                            <label class="font-semibold text-lg">
                                Complaint Details
                            </label>

                            <textarea
                                name="complaint"
                                rows="6"
                                placeholder="Write your hostel complaint here..."
                                class="w-full border p-4 rounded-xl mt-3"
                                required></textarea>

                        </div>

                        <div class="mt-6">

                            <button type="submit"
                                name="add_complaint"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl text-lg">

                                <i class="fa fa-paper-plane mr-2"></i>

                                Submit Complaint

                            </button>

                        </div>

                    </form>

                </div>

                <!-- COMPLAINT TABLE -->

                <div class="bg-white rounded-2xl shadow overflow-hidden">

                    <div class="p-6 border-b">

                        <h2 class="text-3xl font-bold">
                            My Complaints
                        </h2>

                    </div>

                    <table class="w-full">

                        <tr class="bg-gray-100">

                            <th class="p-4 text-left">
                                Complaint
                            </th>

                            <th class="p-4 text-left">
                                Status
                            </th>

                            <th class="p-4 text-left">
                                Action
                            </th>

                        </tr>

                        <?php while ($row = mysqli_fetch_assoc($complaints)) { ?>

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-4">

                                    <?php echo $row['complaint']; ?>

                                </td>

                                <td class="p-4">

                                    <?php
                                    if ($row['status'] == 'Pending') {
                                        echo '<span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full">Pending</span>';
                                    } else {
                                        echo '<span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">Solved</span>';
                                    }
                                    ?>

                                </td>

                                <td class="p-4">

                                    <a href="?delete=<?php echo $row['id']; ?>"
                                        onclick="return confirm('Delete complaint?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg">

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

</body>

</html>
<?php include '../includes/footer.php'; ?>