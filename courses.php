<?php
session_start();
include 'db.php';
$page_title = "Courses";

/* ADD */
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $inst = $_POST['instructor'];

    $conn->query("INSERT INTO course (Course_Name, Instructor_ID)
                  VALUES ('$name', $inst)");

    header("Location: courses.php");
}

/* FETCH COURSES */
$result = $conn->query("
SELECT 
    course.Course_Name,
    instructor.Instructor_Name,
    department.Dept_Name
FROM course
LEFT JOIN instructor ON course.Instructor_ID = instructor.Instructor_ID
LEFT JOIN department ON instructor.Dept_ID = department.Dept_ID
");

/* FETCH DEPARTMENTS */
$departments = $conn->query("SELECT * FROM department");

/* FETCH INSTRUCTORS */
$instructors = $conn->query("SELECT * FROM instructor");
?>

<?php include 'layout.php'; ?>

<div class="container">

<h2>Add Course</h2>

<form method="POST">

<input type="text" name="name" placeholder="Course Name" required>

<!-- DEPARTMENT -->
<select id="dept" onchange="filterInstructor()" required>
    <option value="">Select Department</option>
    <?php while($d = $departments->fetch_assoc()){ ?>
        <option value="<?= $d['Dept_ID'] ?>">
            <?= $d['Dept_Name'] ?>
        </option>
    <?php } ?>
</select>

<!-- INSTRUCTOR -->
<select name="instructor" id="instructor" required>
    <option value="">Select Instructor</option>
    <?php while($i = $instructors->fetch_assoc()){ ?>
        <option value="<?= $i['Instructor_ID'] ?>" data-dept="<?= $i['Dept_ID'] ?>">
            <?= $i['Instructor_Name'] ?>
        </option>
    <?php } ?>
</select>

<button name="add">Add Course</button>

</form>

<hr>

<!-- LIST -->
<?php while($row = $result->fetch_assoc()){ ?>
<div class="box">
    <h3>
        <?= $row['Course_Name'] ?> 
        (<?= $row['Instructor_Name'] ?> - <?= $row['Dept_Name'] ?>)
    </h3>
</div>
<?php } ?>

</div>

<script>
function filterInstructor(){
    var dept = document.getElementById("dept").value;
    var inst = document.getElementById("instructor");

    for (var i = 0; i < inst.options.length; i++) {
        var option = inst.options[i];
        if(option.value === "") continue;

        if(option.getAttribute("data-dept") === dept){
            option.style.display = "block";
        } else {
            option.style.display = "none";
        }
    }

    inst.value = "";
}
</script>