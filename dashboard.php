<?php
include 'db.php';
$page_title="College Dashboard";

$s=$conn->query("SELECT COUNT(*) c FROM Student")->fetch_assoc()['c'];
$c=$conn->query("SELECT COUNT(*) c FROM Course")->fetch_assoc()['c'];
$i=$conn->query("SELECT COUNT(*) c FROM Instructor")->fetch_assoc()['c'];
$d=$conn->query("SELECT COUNT(*) c FROM Department")->fetch_assoc()['c'];
$e=$conn->query("SELECT COUNT(*) c FROM Enrollment")->fetch_assoc()['c'];
?>

<?php include 'layout.php'; ?>

<div class="container">

<div class="card">
<h2>College Dashboard</h2>

<p>Students: <?php echo $s; ?></p>
<p>Courses: <?php echo $c; ?></p>
<p>Instructors: <?php echo $i; ?></p>
<p>Departments: <?php echo $d; ?></p>
<p>Enrollments: <?php echo $e; ?></p>

<div style="width:300px;margin:auto;">
<canvas id="chart"></canvas>
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById("chart"),{
type:'doughnut',
data:{
labels:['Students','Courses','Instructors','Departments','Enrollments'],
datasets:[{
data:[
<?php echo $s;?>,
<?php echo $c;?>,
<?php echo $i;?>,
<?php echo $d;?>,
<?php echo $e;?>
],
backgroundColor:[
'#6366f1','#22c55e','#f59e0b','#ef4444','#06b6d4'
]
}]
},
options:{
    responsive:true,
    maintainAspectRatio:false
}
});
</script>

</div>

</body>
</html>