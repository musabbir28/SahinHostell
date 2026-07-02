<?php
include('admin_auth.php');
include('../includes/db.php');

/* ADD ROOM */

if (isset($_POST['add_room'])) {

    $room_no = $_POST['room_no'];
    $capacity = $_POST['capacity'];

    mysqli_query(
        $conn,

        "INSERT INTO rooms(room_no, capacity)

    VALUES('$room_no','$capacity')"
    );
}

/* DELETE ROOM */

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query(
        $conn,
        "DELETE FROM rooms WHERE id='$id'"
    );

    header("Location: rooms.php");
    exit();
}

/* UPDATE ROOM */

if (isset($_POST['update_room'])) {

    $id = $_POST['id'];
    $room_no = $_POST['room_no'];
    $capacity = $_POST['capacity'];

    mysqli_query(
        $conn,

        "UPDATE rooms SET

    room_no='$room_no',
    capacity='$capacity'

    WHERE id='$id'"
    );
}

/* EDIT ROOM */

$editData = null;

if (isset($_GET['edit'])) {

    $edit_id = $_GET['edit'];

    $editQuery = mysqli_query(
        $conn,

        "SELECT * FROM rooms
    WHERE id='$edit_id'"
    );

    $editData = mysqli_fetch_assoc($editQuery);
}

/* TOTAL ROOMS */

$roomCount = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM rooms")
);

/* GET ROOMS */

$rooms = mysqli_query(
    $conn,

    "SELECT * FROM rooms
ORDER BY id DESC"
);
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
                    class="block bg-blue-600 px-4 py-3 rounded-lg">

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
                    Room Management
                </h1>

                <p class="text-gray-500 mt-2">
                    Manage all hostel rooms and capacities
                </p>

            </div>

            <div class="flex items-center gap-5">

                <!-- TOTAL ROOMS -->

                <div class="bg-blue-100 text-blue-700 px-6 py-4 rounded-2xl">

                    <div class="flex items-center gap-3">

                        <i class="fa fa-bed text-2xl"></i>

                        <div>

                            <p class="text-sm">
                                Total Rooms
                            </p>

                            <h2 class="text-2xl font-bold">
                                <?php echo $roomCount; ?>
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
                    if ($editData) {
                        echo "Edit Room";
                    } else {
                        echo "Add New Room";
                    }
                    ?>

                </h2>

                <form method="POST">

                    <?php if ($editData) { ?>

                        <input type="hidden"
                            name="id"
                            value="<?php echo $editData['id']; ?>">

                    <?php } ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- ROOM NUMBER -->

                        <div>

                            <label class="font-semibold">
                                Room Number
                            </label>

                            <input type="text"
                                name="room_no"

                                value="<?php
                                        echo $editData['room_no'] ?? '';
                                        ?>"

                                class="w-full border p-3 rounded-lg mt-2"
                                required>

                        </div>

                        <!-- CAPACITY -->

                        <div>

                            <label class="font-semibold">
                                Capacity
                            </label>

                            <input type="number"
                                name="capacity"

                                value="<?php
                                        echo $editData['capacity'] ?? '';
                                        ?>"

                                class="w-full border p-3 rounded-lg mt-2"
                                required>

                        </div>

                    </div>

                    <!-- BUTTON -->

                    <div class="mt-6">

                        <?php if ($editData) { ?>

                            <button type="submit"
                                name="update_room"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">

                                Update Room

                            </button>

                        <?php } else { ?>

                            <button type="submit"
                                name="add_room"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                                Add Room

                            </button>

                        <?php } ?>

                    </div>

                </form>

            </div>

            <!-- ROOM TABLE -->

            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <table class="w-full">

                    <tr class="bg-gray-100">

                        <th class="p-5 text-left">
                            Room No
                        </th>

                        <th class="p-5 text-left">
                            Capacity
                        </th>

                        <th class="p-5 text-center">
                            Action
                        </th>

                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($rooms)) { ?>

                        <tr class="border-b hover:bg-gray-50 transition">

                            <td class="p-5 font-semibold">
                                <?php echo $row['room_no']; ?>
                            </td>

                            <td class="p-5">
                                <?php echo $row['capacity']; ?>
                            </td>

                            <td class="p-5 flex gap-3" align="right">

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