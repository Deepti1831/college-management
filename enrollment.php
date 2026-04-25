<?php
session_start();
include 'db.php';
$page_title = "Enrollment";

/* ENROLL STUDENT */
if(isset($_POST['enroll'])){
    $student = $_POST['student'];
    $course = $_POST['course'];

    $conn->query("INSERT INTO Enrollment (Student_ID, Course_ID)
                  VALUES ($student, $course)");

    header("Location: enrollment.php");
}

/* DELETE ENROLLMENT */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM Enrollment WHERE Enrollment_ID=$id");

    header("Location: enrollment.php");
}

/* DATA */
$students = $conn->query("SELECT * FROM Student");
$courses = $conn->query("SELECT * FROM Course");

$result = $conn->query("
SELECT Enrollment.Enrollment_ID,
       Student.Student_Name,
       Course.Course_Name
FROM Enrollment
JOIN Student ON Enrollment.Student_ID = Student.Student_ID
JOIN Course ON Enrollment.Course_ID = Course.Course_ID
");
?>

<?php include 'layout.php'; ?>

<div class="main">
<div class="container">

<h2>Enroll Student in Course</h2>

<!-- ENROLL FORM -->
<form method="POST">

<select name="student" required>
<option value="">Select Student</option>
<?php while($s = $students->fetch_assoc()){ ?>
<option value="<?= $s['Student_ID'] ?>">
    <?= $s['Student_Name'] ?>
</option>
<?php } ?>
</select>

<select name="course" required>
<option value="">Select Course</option>
<?php while($c = $courses->fetch_assoc()){ ?>
<option value="<?= $c['Course_ID'] ?>">
    <?= $c['Course_Name'] ?>
</option>
<?php } ?>
</select>

<button name="enroll">Enroll</button>

</form>

<hr>

<h3>Enrolled Students</h3>

<?php while($row = $result->fetch_assoc()){ ?>

<div class="course-box">

    👤 <?= $row['Student_Name'] ?>
    ➜ 📘 <?= $row['Course_Name'] ?>

    <a href="?delete=<?= $row['Enrollment_ID'] ?>"
       onclick="return confirm('Remove enrollment?')">
       Remove
    </a>

</div>

<?php } ?>

</div>
</div>

</body>
</html>
