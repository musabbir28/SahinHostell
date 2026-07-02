<?php
include('../includes/auth.php');
include('../includes/db.php');

$student_id = $_SESSION['student_id'];


/* SUBMIT PAYMENT */

if (isset($_POST['submit_payment'])) {

    $amount          = $_POST['amount'];
    $month           = $_POST['month'];
    $payment_method  = $_POST['payment_method'];
    $transaction_id  = $_POST['transaction_id'];
    $sender_number   = $_POST['sender_number'];

    mysqli_query(
        $conn,

        "INSERT INTO payments
    (
        student_id,
        amount,
        month,
        payment_method,
        transaction_id,
        sender_number,
        status
    )

    VALUES
    (
        '$student_id',
        '$amount',
        '$month',
        '$payment_method',
        '$transaction_id',
        '$sender_number',
        'Pending'
    )"
    );

    $success = "Payment submitted successfully!";
}

/* GET STUDENT */

$student = mysqli_fetch_assoc(

    mysqli_query(
        $conn,

        "SELECT * FROM students
    WHERE id='$student_id'"
    )
);

/* GET PAYMENTS */

$payments = mysqli_query(
    $conn,

    "SELECT * FROM payments

WHERE student_id='$student_id'

ORDER BY id DESC"
);

/* COUNTS */

$totalPayments = mysqli_num_rows($payments);

mysqli_data_seek($payments, 0);

$paidCount = mysqli_num_rows(

    mysqli_query(
        $conn,

        "SELECT * FROM payments

    WHERE student_id='$student_id'
    AND status='Paid'"
    )
);

$pendingCount = mysqli_num_rows(

    mysqli_query(
        $conn,

        "SELECT * FROM payments

    WHERE student_id='$student_id'
    AND status='Pending'"
    )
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
                        class="block bg-blue-600 px-4 py-3 rounded-lg">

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
                        Payment System
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Submit your hostel payment securely
                    </p>

                </div>

                <div class="grid grid-cols-2 sm:flex gap-4 w-full md:w-auto">

                    <!-- TOTAL PAYMENTS -->
                    <div class="bg-blue-100/80 text-blue-800 p-4 md:px-6 md:py-4 rounded-xl border border-blue-200/50 shadow-sm flex flex-col justify-center min-w-[110px] md:min-w-[130px]">
                        <p class="text-xs md:text-sm font-semibold opacity-90 uppercase tracking-wider">Total Payments</p>
                        <h2 class="text-2xl md:text-3xl font-black mt-1">
                            <?php echo $totalPayments; ?>
                        </h2>
                    </div>

                    <!-- PAID -->
                    <div class="bg-green-100/80 text-green-800 p-4 md:px-6 md:py-4 rounded-xl border border-green-200/50 shadow-sm flex flex-col justify-center min-w-[110px] md:min-w-[130px]">
                        <p class="text-xs md:text-sm font-semibold opacity-90 uppercase tracking-wider">Paid</p>
                        <h2 class="text-2xl md:text-3xl font-black mt-1">
                            <?php echo $paidCount; ?>
                        </h2>
                    </div>

                    <!-- PENDING -->
                    <div class="bg-yellow-100/80 text-yellow-800 p-4 md:px-6 md:py-4 rounded-xl border border-yellow-200/50 shadow-sm flex flex-col justify-center min-w-[110px] md:min-w-[130px] col-span-2 sm:col-span-1">
                        <p class="text-xs md:text-sm font-semibold opacity-90 uppercase tracking-wider">Pending</p>
                        <h2 class="text-2xl md:text-3xl font-black mt-1">
                            <?php echo $pendingCount; ?>
                        </h2>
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

                <!-- PAYMENT METHODS -->



                <!-- PAYMENT FORM -->

                <div class="bg-white p-8 rounded-2xl shadow mb-10">

                    <h2 class="text-2xl font-bold mb-6">
                        Submit Payment
                    </h2>

                    <form method="POST">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- AMOUNT -->

                            <div>

                                <label class="font-semibold">
                                    Payment Amount
                                </label>

                                <input type="number"
                                    name="amount"
                                    class="w-full border p-3 rounded-lg mt-2"
                                    placeholder="Enter Amount"
                                    required>

                            </div>

                            <!-- MONTH -->

                            <div>

                                <label class="font-semibold">
                                    Payment Month
                                </label>

                                <input type="text"
                                    name="month"
                                    class="w-full border p-3 rounded-lg mt-2"
                                    placeholder="Example: May 2026"
                                    required>

                            </div>

                            <!-- METHOD -->

                            <div>

                                <label class="font-semibold">
                                    Payment Method
                                </label>

                                <select name="payment_method"
                                    class="w-full border p-3 rounded-lg mt-2"
                                    required>

                                    <option value="">
                                        Select Method
                                    </option>

                                    <option value="bKash">
                                        bKash
                                    </option>

                                    <option value="Nagad">
                                        Nagad
                                    </option>

                                    <option value="Bank">
                                        Bank
                                    </option>

                                    <option value="Cash">
                                        Cash
                                    </option>

                                </select>

                            </div>

                            <!-- TRANSACTION ID -->

                            <div>

                                <label class="font-semibold">
                                    Transaction ID
                                </label>

                                <input type="text"
                                    name="transaction_id"
                                    class="w-full border p-3 rounded-lg mt-2"
                                    placeholder="Enter Transaction ID">

                            </div>

                            <!-- SENDER NUMBER -->

                            <div>

                                <label class="font-semibold">
                                    Sender Number
                                </label>

                                <input type="text"
                                    name="sender_number"
                                    class="w-full border p-3 rounded-lg mt-2"
                                    placeholder="01XXXXXXXXX">

                            </div>

                            <!-- ROOM -->

                            <div>

                                <label class="font-semibold">
                                    Room Number
                                </label>

                                <input type="text"
                                    value="<?php echo $student['room_no']; ?>"
                                    class="w-full border p-3 rounded-lg mt-2 bg-gray-100"
                                    readonly>

                            </div>

                        </div>

                        <!-- BUTTON -->

                        <div class="mt-6">

                            <button type="submit"
                                name="submit_payment"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg">

                                Submit Payment

                            </button>

                        </div>

                    </form>

                </div>

                <!-- PAYMENT HISTORY -->

                <div class="bg-white rounded-2xl shadow overflow-hidden">

                    <div class="p-6 border-b">

                        <h2 class="text-2xl font-bold">
                            Payment History
                        </h2>

                    </div>

                    <table class="w-full">

                        <tr class="bg-gray-100">

                            <th class="p-4 text-left">
                                Amount
                            </th>

                            <th class="p-4 text-left">
                                Month
                            </th>

                            <th class="p-4 text-left">
                                Method
                            </th>

                            <th class="p-4 text-left">
                                Transaction ID
                            </th>

                            <th class="p-4 text-left">
                                Status
                            </th>

                        </tr>

                        <?php while ($row = mysqli_fetch_assoc($payments)) { ?>

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-4">
                                    ৳ <?php echo $row['amount']; ?>
                                </td>

                                <td class="p-4">
                                    <?php echo $row['month']; ?>
                                </td>

                                <td class="p-4">
                                    <?php echo $row['payment_method']; ?>
                                </td>

                                <td class="p-4">
                                    <?php echo $row['transaction_id']; ?>
                                </td>

                                <td class="p-4">

                                    <?php
                                    if ($row['status'] == 'Paid') {
                                        echo '
                                <span class="bg-green-100 text-green-600 px-4 py-2 rounded-full">
                                    Paid
                                </span>';
                                    } else {
                                        echo '
                                <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full">
                                    Pending
                                </span>';
                                    }
                                    ?>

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