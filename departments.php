<?php
session_start();
include 'db.php';
$page_title = "Departments";

/* ADD */
if(isset($_POST['add'])){
    $name = $_POST['name'];

    // Only insert department name (no head column dependency)
    $conn->query("INSERT INTO department (Dept_Name)
                  VALUES ('$name')");

    header("Location: departments.php");
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM department WHERE Dept_ID=$id");
    header("Location: departments.php");
}

/* FETCH */
$result = $conn->query("
SELECT 
    Dept_ID,
    Dept_Name
FROM department
");
?>

<?php include 'layout.php'; ?>

<div class="main">
<div class="container">

<h2>Manage Departments</h2>

<!-- ADD FORM -->
<form method="POST">

    <input type="text" name="name" placeholder="Department Name" required>

    <button name="add">Add Department</button>

</form>

<hr>

<!-- LIST -->
<?php while($row = $result->fetch_assoc()){ ?>

<div class="box">

    <h3>
        <?= $row['Dept_Name'] ?>
    </h3>

    <a href="?delete=<?= $row['Dept_ID'] ?>" 
       onclick="return confirm('Delete department?')">
       Delete
    </a>

</div>

<?php } ?>

</div>
</div>

</body>
</html>