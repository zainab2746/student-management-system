<?php include("header.php"); ?>

<?php
$conn = mysqli_connect("localhost", "root", "", "techskills_db");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM students WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        $deleteMsg = "<div class='alert alert-danger'>❌ Student deleted!</div>";
    }
}

$searchQuery = "";
if (isset($_GET['course']) && !empty($_GET['course'])) {
    $course = mysqli_real_escape_string($conn, $_GET['course']);
    $searchQuery = "WHERE course LIKE '%$course%'";
}

$sql = "SELECT * FROM students $searchQuery ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="card shadow p-4">
    <h2 class="mb-4 text-primary">Students List</h2>
    <?php if (isset($deleteMsg)) echo $deleteMsg; ?>

    <form method="GET" action="" class="row g-3 mb-3">
        <div class="col-md-8">
            <input type="text" name="course" class="form-control" placeholder="Search by Course">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="view_students.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <table class="table table-hover table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Reg Date</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['email']; ?></td>
                <td><?= $row['course']; ?></td>
                <td><?= $row['registration_date']; ?></td>
                <td>
                    <a href="view_students.php?delete=<?= $row['id']; ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Delete this student?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <a href="add_student.php" class="btn btn-success">➕ Add New Student</a>
</div>

<?php include("footer.php"); ?>
