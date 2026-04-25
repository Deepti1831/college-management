<?php
session_start();
include 'db.php';
$page_title = "Students";

/* ADD STUDENT + ENROLL */
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $courses = isset($_POST['courses']) ? $_POST['courses'] : [];

    // Insert student
    $conn->query("INSERT INTO student (Name) VALUES ('$name')");
    $student_id = $conn->insert_id;

    // Insert enrollment
    foreach($courses as $course){
        $conn->query("INSERT INTO enrollment (Student_ID, Course_ID)
                      VALUES ($student_id, $course)");
    }

    header("Location: students.php");
}

/* FETCH STUDENTS */
$result = $conn->query("
SELECT 
    student.Student_ID,
    student.Name,
    GROUP_CONCAT(course.Course_Name SEPARATOR ', ') AS Courses
FROM student
LEFT JOIN enrollment ON student.Student_ID = enrollment.Student_ID
LEFT JOIN course ON enrollment.Course_ID = course.Course_ID
GROUP BY student.Student_ID
");

/* FETCH DEPARTMENTS */
$departments = $conn->query("SELECT Dept_ID, Dept_Name FROM department");

/* FETCH COURSES WITH DEPT */
$courses = $conn->query("
SELECT 
    course.Course_ID,
    course.Course_Name,
    department.Dept_ID,
    department.Dept_Name
FROM course
JOIN instructor ON course.Instructor_ID = instructor.Instructor_ID
JOIN department ON instructor.Dept_ID = department.Dept_ID
");
?>

<?php include 'layout.php'; ?>

<div class="main">
<div class="container">

<h2>Add Student</h2>

<form method="POST">

    <input type="text" name="name" placeholder="Student Name" required>

    <!-- DEPARTMENT -->
    <select id="dept" onchange="filterCourses()" required>
        <option value="">Select Department</option>
        <?php while($d = $departments->fetch_assoc()){ ?>
            <option value="<?= $d['Dept_ID'] ?>">
                <?= $d['Dept_Name'] ?>
            </option>
        <?php } ?>
    </select>

    <!-- COURSES MULTI SELECT -->
    <select name="courses[]" id="courses" multiple required style="height:120px;">
        <?php while($c = $courses->fetch_assoc()){ ?>
            <option value="<?= $c['Course_ID'] ?>" data-dept="<?= $c['Dept_ID'] ?>">
                <?= $c['Course_Name'] ?> (<?= $c['Dept_Name'] ?>)
            </option>
        <?php } ?>
    </select>

    <button name="add">Add Student</button>

</form>

<hr>

<!-- STUDENT LIST -->
<?php while($row = $result->fetch_assoc()){ ?>

<div class="box">
    <h3><?= $row['Name'] ?></h3>
    <p>📚 <?= $row['Courses'] ? $row['Courses'] : "No courses enrolled" ?></p>
</div>

<?php } ?>

</div>
</div>

<script>
function filterCourses(){
    var dept = document.getElementById("dept").value;
    var courses = document.getElementById("courses");

    for (var i = 0; i < courses.options.length; i++) {
        var option = courses.options[i];

        if(option.getAttribute("data-dept") === dept){
            option.style.display = "block";
        } else {
            option.style.display = "none";
        }
    }

    courses.value = "";
}
</script>

</body>
</html>