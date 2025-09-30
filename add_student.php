<?php include("header.php"); ?>

<?php
$conn = mysqli_connect("localhost", "root", "", "techskills_db");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $reg_date = mysqli_real_escape_string($conn, $_POST['registration_date']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='alert alert-danger'>❌ Invalid email format!</div>";
    } else {
        $sql = "INSERT INTO students (name, email, course, registration_date)
                VALUES ('$name', '$email', '$course', '$reg_date')";
        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success'>✅ Student added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<div class="card shadow p-4">
    <h2 class="mb-4 text-primary">Add New Student</h2>
    <?php if (isset($message)) echo $message; ?>
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Course</label>
            <input type="text" name="course" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Registration Date</label>
            <input type="date" name="registration_date" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Add Student</button>
        <a href="view_students.php" class="btn btn-primary">View Students</a>
    </form>
</div>

<?php include("footer.php"); ?>
