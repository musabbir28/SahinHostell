<?php
include ('admin_auth.php');
include ('../includes/db.php');

/* ADD NOTICE */

if(isset($_POST['add_notice'])){

    $title = $_POST['title'];
    $description = $_POST['description'];

    mysqli_query($conn,

    "INSERT INTO notices(title, description)

    VALUES('$title','$description')");
}

/* DELETE NOTICE */

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM notices WHERE id='$id'");

    header("Location: notices.php");
    exit();
}

/* UPDATE NOTICE */

if(isset($_POST['update_notice'])){

    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    mysqli_query($conn,

    "UPDATE notices SET

    title='$title',
    description='$description'

    WHERE id='$id'");
}

/* EDIT NOTICE */

$editData = null;

if(isset($_GET['edit'])){

    $edit_id = $_GET['edit'];

    $editQuery = mysqli_query($conn,

    "SELECT * FROM notices
    WHERE id='$edit_id'");

    $editData = mysqli_fetch_assoc($editQuery);
}

/* TOTAL NOTICES */

$noticeCount = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM notices")
);

/* GET NOTICES */

$notices = mysqli_query($conn,

"SELECT * FROM notices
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
                   class="block bg-blue-600 px-4 py-3 rounded-lg">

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
                    Notice Management
                </h1>

                <p class="text-gray-500 mt-2">
                    Publish and manage hostel notices
                </p>

            </div>

            <div class="flex items-center gap-5">

                <!-- TOTAL NOTICES -->

                <div class="bg-purple-100 text-purple-700 px-6 py-4 rounded-2xl">

                    <div class="flex items-center gap-3">

                        <i class="fa fa-bullhorn text-2xl"></i>

                        <div>

                            <p class="text-sm">
                                Total Notices
                            </p>

                            <h2 class="text-2xl font-bold">
                                <?php echo $noticeCount; ?>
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
                        echo "Edit Notice";
                    }else{
                        echo "Publish New Notice";
                    }
                    ?>

                </h2>

                <form method="POST">

                    <?php if($editData){ ?>

                    <input type="hidden"
                           name="id"
                           value="<?php echo $editData['id']; ?>">

                    <?php } ?>

                    <!-- TITLE -->

                    <div class="mb-6">

                        <label class="font-semibold">
                            Notice Title
                        </label>

                        <input type="text"
                               name="title"

                               value="<?php
                               echo $editData['title'] ?? '';
                               ?>"

                               class="w-full border p-3 rounded-lg mt-2"
                               required>

                    </div>

                    <!-- DESCRIPTION -->

                    <div class="mb-6">

                        <label class="font-semibold">
                            Notice Description
                        </label>

                        <textarea name="description"
                                  rows="5"
                                  class="w-full border p-3 rounded-lg mt-2"
                                  required><?php
                                  echo $editData['description'] ?? '';
                                  ?></textarea>

                    </div>

                    <!-- BUTTON -->

                    <?php if($editData){ ?>

                    <button type="submit"
                            name="update_notice"
                            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">

                        Update Notice

                    </button>

                    <?php } else { ?>

                    <button type="submit"
                            name="add_notice"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                        Publish Notice

                    </button>

                    <?php } ?>

                </form>

            </div>

            <!-- NOTICE TABLE -->

            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <table class="w-full">

                    <tr class="bg-gray-100">

                        <th class="p-5 text-left">
                            Title
                        </th>

                        <th class="p-5 text-left">
                            Description
                        </th>

                        <th class="p-5 text-left">
                            Date
                        </th>

                        <th class="p-5 text-left">
                            Action
                        </th>

                    </tr>

                    <?php while($row = mysqli_fetch_assoc($notices)){ ?>

                    <tr class="border-b hover:bg-gray-50 transition">

                        <td class="p-5 font-semibold">
                            <?php echo $row['title']; ?>
                        </td>

                        <td class="p-5">
                            <?php echo $row['description']; ?>
                        </td>

                        <td class="p-5">
                            <?php echo $row['created_at']; ?>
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