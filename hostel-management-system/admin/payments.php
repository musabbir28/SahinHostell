
<?php
include ('admin_auth.php');
include ('../includes/db.php');


/* ADD PAYMENT */

if(isset($_POST['add_payment'])){

    $student_id      = $_POST['student_id'];
    $amount          = $_POST['amount'];
    $month           = $_POST['month'];
    $payment_method  = $_POST['payment_method'];
    $transaction_id  = $_POST['transaction_id'];
    $sender_number   = $_POST['sender_number'];
    $status          = $_POST['status'];
    $admin_note      = $_POST['admin_note'];

    mysqli_query($conn,

    "INSERT INTO payments
    (
        student_id,
        amount,
        month,
        payment_method,
        transaction_id,
        sender_number,
        status,
        admin_note
    )

    VALUES
    (
        '$student_id',
        '$amount',
        '$month',
        '$payment_method',
        '$transaction_id',
        '$sender_number',
        '$status',
        '$admin_note'
    )");
}

/* DELETE PAYMENT */

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM payments WHERE id='$id'");

    header("Location: payments.php");
    exit();
}

/* UPDATE PAYMENT */

if(isset($_POST['update_payment'])){

    $id              = $_POST['id'];
    $student_id      = $_POST['student_id'];
    $amount          = $_POST['amount'];
    $month           = $_POST['month'];
    $payment_method  = $_POST['payment_method'];
    $transaction_id  = $_POST['transaction_id'];
    $sender_number   = $_POST['sender_number'];
    $status          = $_POST['status'];
    $admin_note      = $_POST['admin_note'];

    mysqli_query($conn,

    "UPDATE payments SET

    student_id='$student_id',
    amount='$amount',
    month='$month',
    payment_method='$payment_method',
    transaction_id='$transaction_id',
    sender_number='$sender_number',
    status='$status',
    admin_note='$admin_note'

    WHERE id='$id'");
}

/* MARK AS PAID */

if(isset($_GET['paid'])){

    $id = $_GET['paid'];

    mysqli_query($conn,

    "UPDATE payments SET
    status='Paid'

    WHERE id='$id'");

    header("Location: payments.php");
    exit();
}

/* EDIT PAYMENT */

$editData = null;

if(isset($_GET['edit'])){

    $edit_id = $_GET['edit'];

    $editQuery = mysqli_query($conn,

    "SELECT * FROM payments
    WHERE id='$edit_id'");

    $editData = mysqli_fetch_assoc($editQuery);
}

/* TOTAL PAYMENTS */

$paymentCount = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM payments")
);

/* PAID PAYMENTS */

$paidCount = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM payments WHERE status='Paid'")
);

/* PENDING PAYMENTS */

$pendingCount = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM payments WHERE status='Pending'")
);

/* TOTAL AMOUNT */

$totalAmountQuery = mysqli_query($conn,
"SELECT SUM(amount) as total FROM payments WHERE status='Paid'");

$totalAmountData = mysqli_fetch_assoc($totalAmountQuery);

$totalAmount = $totalAmountData['total'] ?? 0;

/* GET STUDENTS */

$students = mysqli_query($conn,
"SELECT * FROM students ORDER BY name ASC");

/* GET PAYMENTS */

$payments = mysqli_query($conn,

"SELECT payments.*, students.name

FROM payments

JOIN students
ON payments.student_id = students.id

ORDER BY payments.id DESC");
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
                    Payment Management
                </h1>

                <p class="text-gray-500 mt-2">
                    Manage hostel payments using bKash, Cash & Bank
                </p>

            </div>

            <div class="flex gap-4 flex-wrap">

                <div class="bg-blue-100 text-blue-700 px-5 py-4 rounded-2xl">
                    <p>Total Payments</p>
                    <h2 class="text-2xl font-bold">
                        <?php echo $paymentCount; ?>
                    </h2>
                </div>

                <div class="bg-green-100 text-green-700 px-5 py-4 rounded-2xl">
                    <p>Paid</p>
                    <h2 class="text-2xl font-bold">
                        <?php echo $paidCount; ?>
                    </h2>
                </div>

                <div class="bg-yellow-100 text-yellow-700 px-5 py-4 rounded-2xl">
                    <p>Pending</p>
                    <h2 class="text-2xl font-bold">
                        <?php echo $pendingCount; ?>
                    </h2>
                </div>

                <div class="bg-purple-100 text-purple-700 px-5 py-4 rounded-2xl">
                    <p>Total Received</p>
                    <h2 class="text-2xl font-bold">
                        ৳ <?php echo $totalAmount; ?>
                    </h2>
                </div>

            </div>

        </div>

        <!-- CONTENT -->

        <div class="p-10">

            <!-- PAYMENT INFO -->

           <div class="bg-white p-8 rounded-2xl shadow mb-10">

                <h2 class="text-2xl font-bold mb-6">
                    Admin Payment Information
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- BKASH -->

                    <div class="border rounded-2xl p-6 bg-pink-50">

                        <div class="flex items-center gap-3 mb-4">

                            <i class="fa fa-mobile-alt text-3xl text-pink-600"></i>

                            <h3 class="text-2xl font-bold text-pink-600">
                                bKash
                            </h3>

                        </div>

                        <p class="mb-2">
                            Number:
                            <strong>0179413640</strong>
                        </p>

                        <p class="mb-2">
                            Type:
                            <strong>Personal</strong>
                        </p>

                        <p>
                            Send money and submit Transaction ID below.
                        </p>

                    </div>

                    <!-- NAGAD -->

                    <div class="border rounded-2xl p-6 bg-orange-50">

                        <div class="flex items-center gap-3 mb-4">

                            <i class="fa fa-wallet text-3xl text-orange-600"></i>

                            <h3 class="text-2xl font-bold text-orange-600">
                                Nagad
                            </h3>

                        </div>

                        <p class="mb-2">
                            Number:
                            <strong>01794136460</strong>
                        </p>

                        <p class="mb-2">
                            Type:
                            <strong>Personal</strong>
                        </p>

                        <p>
                            Complete payment then submit reference details.
                        </p>

                    </div>

                    <!-- BANK -->

                    <div class="border rounded-2xl p-6 bg-blue-50">

                        <div class="flex items-center gap-3 mb-4">

                            <i class="fa fa-university text-3xl text-blue-600"></i>

                            <h3 class="text-2xl font-bold text-blue-600">
                                Bank
                            </h3>

                        </div>

                        <p class="mb-2">
                            Bank:
                            <strong>Dutch Bangla Bank</strong>
                        </p>

                        <p class="mb-2">
                            AC No:
                            <strong>8797297386</strong>
                        </p>

                        <p>
                            Transfer payment and submit transaction reference.
                        </p>

                    </div>

                </div>

            </div>

            <!-- FORM -->

            <div class="bg-white p-8 rounded-2xl shadow mb-10">

                <h2 class="text-2xl font-bold mb-6">

                    <?php
                    if($editData){
                        echo "Edit Payment";
                    }else{
                        echo "Add New Payment";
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

                        <div>
                            <label class="font-semibold">Student</label>

                            <select name="student_id"
                                    class="w-full border p-3 rounded-lg mt-2"
                                    required>

                                <option value="">
                                    Select Student
                                </option>

                                <?php
                                mysqli_data_seek($students, 0);

                                while($student = mysqli_fetch_assoc($students)){
                                ?>

                                <option value="<?php echo $student['id']; ?>"

                                <?php
                                if(($editData['student_id'] ?? '') == $student['id']){
                                    echo 'selected';
                                }
                                ?>

                                >
                                    <?php echo $student['name']; ?>
                                </option>

                                <?php } ?>

                            </select>
                        </div>

                        <div>
                            <label class="font-semibold">Amount</label>

                            <input type="number"
                                   name="amount"
                                   value="<?php echo $editData['amount'] ?? ''; ?>"
                                   class="w-full border p-3 rounded-lg mt-2"
                                   required>
                        </div>

                        <div>
                            <label class="font-semibold">Month</label>

                            <input type="text"
                                   name="month"
                                   value="<?php echo $editData['month'] ?? ''; ?>"
                                   placeholder="Example: May 2026"
                                   class="w-full border p-3 rounded-lg mt-2"
                                   required>
                        </div>

                        <div>
                            <label class="font-semibold">Payment Method</label>

                            <select name="payment_method"
                                    class="w-full border p-3 rounded-lg mt-2"
                                    required>

                                <option value="bKash">bKash</option>
                                <option value="Cash">Cash</option>
                                <option value="Bank">Bank</option>

                            </select>
                        </div>

                        <div>
                            <label class="font-semibold">Transaction ID</label>

                            <input type="text"
                                   name="transaction_id"
                                   value="<?php echo $editData['transaction_id'] ?? ''; ?>"
                                   class="w-full border p-3 rounded-lg mt-2">
                        </div>

                        <div>
                            <label class="font-semibold">Sender Number</label>

                            <input type="text"
                                   name="sender_number"
                                   value="<?php echo $editData['sender_number'] ?? ''; ?>"
                                   class="w-full border p-3 rounded-lg mt-2">
                        </div>

                        <div>
                            <label class="font-semibold">Status</label>

                            <select name="status"
                                    class="w-full border p-3 rounded-lg mt-2"
                                    required>

                                <option value="Pending">Pending</option>
                                <option value="Paid">Paid</option>

                            </select>
                        </div>

                    </div>

                    <div class="mt-6">

                        <label class="font-semibold">
                            Admin Note
                        </label>

                        <textarea name="admin_note"
                                  rows="4"
                                  class="w-full border p-3 rounded-lg mt-2"><?php echo $editData['admin_note'] ?? ''; ?></textarea>

                    </div>

                    <div class="mt-6">

                        <?php if($editData){ ?>

                        <button type="submit"
                                name="update_payment"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">

                            Update Payment

                        </button>

                        <?php } else { ?>

                        <button type="submit"
                                name="add_payment"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                            Add Payment

                        </button>

                        <?php } ?>

                    </div>

                </form>

            </div>

            <!-- TABLE -->

            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <table class="w-full">

                    <tr class="bg-gray-100">

                        <th class="p-4 text-left">Student</th>
                        <th class="p-4 text-left">Amount</th>
                        <th class="p-4 text-left">Month</th>
                        <th class="p-4 text-left">Method</th>
                        <th class="p-4 text-left">Trx ID</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-left">Action</th>

                    </tr>

                    <?php while($row = mysqli_fetch_assoc($payments)){ ?>

                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-4">
                            <?php echo $row['name']; ?>
                        </td>

                        <td class="p-4">
                            ৳ <?php echo $row['amount']; ?>
                        </td>

                        <td class="p-4">
                            <?php echo $row['month'] ?? 'N/A'; ?>
                        </td>

                        <td class="p-4">
                            <?php echo $row['payment_method']; ?>
                        </td>

                        <td class="p-4">
                            <?php echo $row['transaction_id']; ?>
                        </td>

                        <td class="p-4">

                            <?php
                            if($row['status'] == 'Paid'){
                                echo '<span class="bg-green-100 text-green-600 px-4 py-2 rounded-full">Paid</span>';
                            }else{
                                echo '<span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full">Pending</span>';
                            }
                            ?>

                        </td>

                        <td class="p-4 flex gap-2 flex-wrap">

                            <?php if($row['status'] == 'Pending'){ ?>

                            <a href="?paid=<?php echo $row['id']; ?>"
                               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">

                                Paid

                            </a>

                            <?php } ?>

                            <a href="?edit=<?php echo $row['id']; ?>"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                                Edit

                            </a>

                            <a href="?delete=<?php echo $row['id']; ?>"
                               onclick="return confirm('Delete payment?')"
                               class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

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
