<?php
session_start();
include 'db.php';
$page_title = "Instructors";

/* ADD */
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $dept = $_POST['dept'];

    $conn->query("INSERT INTO Instructor (Instructor_Name, Dept_ID)
                  VALUES ('$name', $dept)");

    header("Location: instructors.php");
}

/* UPDATE */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $dept = $_POST['dept'];

    $conn->query("UPDATE Instructor SET 
        Instructor_Name='$name',
        Dept_ID=$dept
        WHERE Instructor_ID=$id");

    header("Location: instructors.php");
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM Instructor WHERE Instructor_ID=$id");

    header("Location: instructors.php");
}

/* FETCH */
$result = $conn->query("
SELECT Instructor.*, Department.Dept_Name
FROM Instructor
LEFT JOIN Department ON Instructor.Dept_ID = Department.Dept_ID
");

$departments = $conn->query("SELECT * FROM Department");
?>

<?php include 'layout.php'; ?>

<div class="main">
<div class="container">

<h2>Manage Instructors</h2>

<form method="POST">
<input type="text" name="name" placeholder="Instructor Name" required>

<select name="dept" required>
<option value="">Select Department</option>
<?php while($d = $departments->fetch_assoc()){ ?>
<option value="<?= $d['Dept_ID'] ?>"><?= $d['Dept_Name'] ?></option>
<?php } ?>
</select>

<button name="add">Add Instructor</button>
</form>

<hr>

<?php while($row = $result->fetch_assoc()){ ?>

<div class="course-box">

<?= $row['Instructor_Name'] ?> (<?= $row['Dept_Name'] ?>)

<button onclick="openModal(
<?= $row['Instructor_ID'] ?>,
'<?= $row['Instructor_Name'] ?>',
<?= $row['Dept_ID'] ?>
)">Edit</button>

<a href="?delete=<?= $row['Instructor_ID'] ?>">Delete</a>

</div>

<?php } ?>

</div>
</div>

<!-- MODAL -->
<div id="modal" class="modal">
<form method="POST">
<input type="hidden" name="id" id="edit_id">
<input type="text" name="name" id="edit_name">

<select name="dept" id="edit_dept">
<?php
$departments->data_seek(0);
while($d = $departments->fetch_assoc()){
?>
<option value="<?= $d['Dept_ID'] ?>"><?= $d['Dept_Name'] ?></option>
<?php } ?>
</select>

<button name="update">Update</button>
<button type="button" onclick="closeModal()">Close</button>
</form>
</div>

<script>
function openModal(id,name,dept){
    modal.style.display="block";
    edit_id.value=id;
    edit_name.value=name;
    edit_dept.value=dept;
}
function closeModal(){
    modal.style.display="none";
}
</script>

</body>
</html>