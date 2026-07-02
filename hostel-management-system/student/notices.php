<?php
include('../includes/auth.php');
include('../includes/db.php');

$student_id = $_SESSION['student_id'];

/* =====================================================
GET STUDENT INFO
===================================================== */

$studentQuery = mysqli_query(
    $conn,

    "SELECT * FROM students
WHERE id='$student_id'"
);

$student = mysqli_fetch_assoc($studentQuery);

/* =====================================================
NOTICE COUNTS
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
GET NOTICES
===================================================== */

$notices = mysqli_query(
    $conn,

    "SELECT * FROM notices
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
                        class="block hover:bg-gray-700 px-4 py-3 rounded-lg">

                        <i class="fa fa-exclamation-circle mr-2"></i>
                        Complaints

                    </a>

                </li>

                <li>

                    <a href="notices.php"
                        class="block bg-blue-600 px-4 py-3 rounded-lg flex justify-between items-center">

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
                        Hostel Notices
                    </h1>

                    <p class="text-gray-500 mt-2">
                        View Latest Hostel Announcements & Updates
                    </p>

                </div>

                <div class="grid grid-cols-2 sm:flex gap-4 w-full md:w-auto">

                    <!-- PAYMENTS -->
                    <div class="bg-blue-100/80 text-blue-800 p-4 md:px-6 md:py-4 rounded-xl border border-blue-200/50 shadow-sm flex items-center gap-3 min-w-[110px] md:min-w-[130px]">
                        <i class="fa fa-money-bill text-xl md:text-2xl opacity-90 shrink-0"></i>
                        <div>
                            <p class="text-xs md:text-sm font-semibold opacity-90 uppercase tracking-wider">Payments</p>
                            <h2 class="text-2xl md:text-3xl font-black mt-0.5">
                                <?php echo $paymentCount; ?>
                            </h2>
                        </div>
                    </div>

                    <!-- COMPLAINTS -->
                    <div class="bg-red-100/80 text-red-800 p-4 md:px-6 md:py-4 rounded-xl border border-red-200/50 shadow-sm flex items-center gap-3 min-w-[110px] md:min-w-[130px]">
                        <i class="fa fa-exclamation-circle text-xl md:text-2xl opacity-90 shrink-0"></i>
                        <div>
                            <p class="text-xs md:text-sm font-semibold opacity-90 uppercase tracking-wider">Complaints</p>
                            <h2 class="text-2xl md:text-3xl font-black mt-0.5">
                                <?php echo $complaintCount; ?>
                            </h2>
                        </div>
                    </div>

                    <!-- ROOM -->
                    <div class="bg-green-100/80 text-green-800 p-4 md:px-6 md:py-4 rounded-xl border border-green-200/50 shadow-sm flex items-center gap-3 min-w-[110px] md:min-w-[130px]">
                        <i class="fa fa-bed text-xl md:text-2xl opacity-90 shrink-0"></i>
                        <div>
                            <p class="text-xs md:text-sm font-semibold opacity-90 uppercase tracking-wider">Room</p>
                            <h2 class="text-2xl md:text-3xl font-black mt-0.5">
                                <?php echo $student['room_no']; ?>
                            </h2>
                        </div>
                    </div>

                    <!-- USER Profile Card -->
                    <div class="bg-gray-900 text-white p-4 md:px-6 md:py-4 rounded-xl border border-gray-800 shadow-sm flex items-center justify-center gap-2 min-w-[110px] md:min-w-[130px] col-span-2 sm:col-span-1 text-xs md:text-sm font-bold">
                        <i class="fa fa-user-circle text-lg md:text-xl opacity-90 shrink-0"></i>
                        <span class="truncate"><?php echo $student['name']; ?></span>
                    </div>

                </div>

            </div>

            <!-- CONTENT -->

            <div class="p-10">

                <!-- NOTICE LIST -->

                <div class="space-y-8">

                    <?php while ($notice = mysqli_fetch_assoc($notices)) { ?>

                        <div class="bg-white rounded-2xl shadow overflow-hidden">

                            <!-- NOTICE TOP -->

                            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-6 flex justify-between items-center">

                                <div>

                                    <h2 class="text-3xl font-bold">

                                        <?php echo $notice['title']; ?>

                                    </h2>

                                    <p class="mt-2 opacity-90">

                                        Hostel Official Notice

                                    </p>

                                </div>

                                <div>

                                    <i class="fa fa-bullhorn text-5xl"></i>

                                </div>

                            </div>

                            <!-- NOTICE BODY -->

                            <div class="p-8">

                                <p class="text-gray-700 text-lg leading-8">

                                    <?php echo nl2br($notice['description']); ?>

                                </p>

                            </div>

                            <!-- FOOTER -->

                            <div class="bg-gray-50 px-8 py-4 flex justify-between items-center">

                                <div class="text-gray-500">

                                    <i class="fa fa-calendar mr-2"></i>

                                    <?php
                                    if (isset($notice['created_at'])) {
                                        echo $notice['created_at'];
                                    } else {
                                        echo date("d M Y");
                                    }
                                    ?>

                                </div>

                                <div>

                                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">

                                        Active

                                    </span>

                                </div>

                            </div>

                        </div>

                    <?php } ?>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
<?php include '../includes/footer.php'; ?>