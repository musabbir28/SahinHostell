<?php
include('../includes/auth.php');
include('../includes/db.php');

$student_id = $_SESSION['student_id'];

/* =========================================
GET STUDENT INFO
========================================= */

$studentQuery = mysqli_query(
    $conn,

    "SELECT * FROM students
WHERE id='$student_id'"
);

$student = mysqli_fetch_assoc($studentQuery);

/* =========================================
COUNTS
========================================= */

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

/* =========================================
LATEST NOTICES
========================================= */

$latestNotices = mysqli_query(
    $conn,

    "SELECT * FROM notices
ORDER BY id DESC
LIMIT 5"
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
                        class="block bg-blue-600 px-4 py-3 rounded-lg">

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
                        Student Dashboard
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Welcome to Sahin Hostel
                    </p>

                </div>

                <div class="bg-gray-900 text-white px-5 py-4 rounded-2xl">

                    <i class="fa fa-user-circle mr-2"></i>

                    <?php echo $student['name']; ?>

                </div>

            </div>

            <!-- CONTENT -->

            <div class="p-10">

                <!-- STUDENT INFORMATION CARD -->

                <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-10">

                    <!-- TOP -->

                    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-8 text-white">

                        <div class="flex items-center gap-6 flex-wrap">

                            <!-- PROFILE IMAGE -->

                            <div class="relative">

                                <?php
                                if (!empty($student['photo'])) {
                                ?>

                                    <img src="../uploads/students/<?php echo $student['photo']; ?>"
                                        class="w-32 h-32 rounded-full border-4 border-white object-cover shadow-lg">

                                <?php
                                } else {
                                ?>

                                    <div class="w-32 h-32 rounded-full bg-white text-blue-700 flex items-center justify-center text-6xl shadow-lg">

                                        <i class="fa fa-user"></i>

                                    </div>

                                <?php } ?>

                                <!-- ONLINE DOT -->

                                <div class="absolute bottom-2 right-2 w-6 h-6 bg-green-500 border-4 border-white rounded-full"></div>

                            </div>

                            <!-- STUDENT DETAILS -->

                            <div>

                                <h2 class="text-4xl font-bold">

                                    <?php echo $student['name']; ?>

                                </h2>

                                <p class="text-lg mt-2 opacity-90">

                                    <?php echo $student['department']; ?>

                                </p>

                                <div class="flex gap-3 mt-4 flex-wrap">

                                    <span class="bg-white text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">

                                        <i class="fa fa-bed mr-2"></i>

                                        Room:
                                        <?php echo $student['room_no']; ?>

                                    </span>

                                    <span class="bg-white text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                        <i class="fa fa-check-circle mr-2"></i>

                                        Active Student

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- BODY -->

                    <div class="p-8">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                            <!-- EMAIL -->

                            <div class="bg-gray-50 p-6 rounded-2xl border">

                                <div class="flex items-center gap-4">

                                    <div class="w-14 h-14 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-2xl">

                                        <i class="fa fa-envelope"></i>

                                    </div>

                                    <div>

                                        <p class="text-gray-500 text-sm">
                                            Email Address
                                        </p>

                                        <h3 class="text-xl font-bold text-gray-800">

                                            <?php echo $student['email']; ?>

                                        </h3>

                                    </div>

                                </div>

                            </div>

                            <!-- PHONE -->

                            <div class="bg-gray-50 p-6 rounded-2xl border">

                                <div class="flex items-center gap-4">

                                    <div class="w-14 h-14 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-2xl">

                                        <i class="fa fa-phone"></i>

                                    </div>

                                    <div>

                                        <p class="text-gray-500 text-sm">
                                            Phone Number
                                        </p>

                                        <h3 class="text-xl font-bold text-gray-800">

                                            <?php echo $student['phone']; ?>

                                        </h3>

                                    </div>

                                </div>

                            </div>

                            <!-- ROOM -->

                            <div class="bg-gray-50 p-6 rounded-2xl border">

                                <div class="flex items-center gap-4">

                                    <div class="w-14 h-14 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-2xl">

                                        <i class="fa fa-bed"></i>

                                    </div>

                                    <div>

                                        <p class="text-gray-500 text-sm">
                                            Assigned Room
                                        </p>

                                        <h3 class="text-xl font-bold text-gray-800">

                                            <?php echo $student['room_no']; ?>

                                        </h3>

                                    </div>

                                </div>

                            </div>

                            <!-- DEPARTMENT -->

                            <div class="bg-gray-50 p-6 rounded-2xl border">

                                <div class="flex items-center gap-4">

                                    <div class="w-14 h-14 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-2xl">

                                        <i class="fa fa-graduation-cap"></i>

                                    </div>

                                    <div>

                                        <p class="text-gray-500 text-sm">
                                            Department
                                        </p>

                                        <h3 class="text-xl font-bold text-gray-800">

                                            <?php echo $student['department']; ?>

                                        </h3>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- LATEST NOTICES -->

                <div class="bg-white rounded-2xl md:rounded-3xl shadow-md md:shadow-lg overflow-hidden">

                    <!-- HEADER -->
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-700 p-5 md:p-6 text-white">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <div>
                                <h2 class="text-2xl md:text-3xl font-bold flex items-center">
                                    <i class="fa fa-bullhorn mr-3 text-xl md:text-3xl"></i>
                                    Latest Notices
                                </h2>
                                <p class="mt-1 md:mt-2 text-xs md:text-sm opacity-90">
                                    Recent hostel announcements and updates
                                </p>
                            </div>
                            <a href="notices.php"
                                class="w-full sm:w-auto text-center bg-white text-purple-700 px-5 py-2.5 md:px-6 md:py-3 rounded-xl font-semibold hover:bg-gray-100 transition text-sm md:text-base shadow-sm">
                                View All Notices
                            </a>
                        </div>
                    </div>

                    <!-- BODY -->
                    <div class="p-5 md:p-8">

                        <?php
                        if (mysqli_num_rows($latestNotices) > 0) {
                        ?>

                            <div class="space-y-4 md:space-y-6">

                                <?php
                                while ($notice = mysqli_fetch_assoc($latestNotices)) {
                                ?>

                                    <!-- NOTICE CARD -->
                                    <div class="border border-gray-200 rounded-xl md:rounded-2xl p-4 md:p-6 hover:shadow-md md:hover:shadow-lg hover:bg-gray-50/50 transition duration-300">

                                        <!-- পরিবর্তনটি এখানে: মোবাইলে কলাম (ওপর-নিচে) আর ডেক্সটপে পাশাপাশি রেসপনসিভ ফ্লেক্স -->
                                        <div class="flex flex-col-reverse md:flex-row justify-between items-start gap-3 md:gap-6">

                                            <!-- LEFT: CONTENT -->
                                            <div class="flex-1 w-full">
                                                <h3 class="text-lg md:text-2xl font-bold text-gray-800 mb-1.5 md:mb-3">
                                                    <?php echo $notice['title']; ?>
                                                </h3>

                                                <p class="text-sm md:text-base text-gray-600 leading-6 md:leading-7">
                                                    <?php
                                                    if (isset($notice['notice'])) {
                                                        echo $notice['notice'];
                                                    } elseif (isset($notice['description'])) {
                                                        echo $notice['description'];
                                                    } elseif (isset($notice['content'])) {
                                                        echo $notice['content'];
                                                    } else {
                                                        echo 'Notice content not found';
                                                    }
                                                    ?>
                                                </p>
                                            </div>

                                            <!-- RIGHT/TOP: DATE BADGE -->
                                            <div class="shrink-0">
                                                <span class="inline-flex items-center bg-purple-50 text-purple-700 px-3 py-1 md:px-4 md:py-2 rounded-full text-xs md:text-sm font-semibold border border-purple-100">
                                                    <i class="fa fa-calendar mr-1.5 md:mr-2"></i>
                                                    <?php
                                                    echo date(
                                                        "d M Y",
                                                        strtotime($notice['created_at'])
                                                    );
                                                    ?>
                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                <?php } ?>

                            </div>

                        <?php
                        } else {
                        ?>
                            <!-- EMPTY -->

                            <div class="text-center py-12 md:py-16">
                                <i class="fa fa-bullhorn text-5xl md:text-7xl text-gray-300 mb-4 md:mb-5"></i>
                                <h2 class="text-xl md:text-3xl font-bold text-gray-500 mb-1.5 md:mb-2">
                                    No Notices Available
                                </h2>
                                <p class="text-sm md:text-base text-gray-400">
                                    Admin has not posted any notice yet.
                                </p>
                            </div>

                        <?php } ?>

                    </div>
                </div>

            </div>

        </div>

    </div>
</body>

</html>

<?php include '../includes/footer.php'; ?>