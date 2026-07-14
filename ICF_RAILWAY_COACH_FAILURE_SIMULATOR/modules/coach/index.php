<?php
require_once __DIR__ . "/../../config/config.php";

if (!isset($conn) || !$conn) {
    die("Database connection failed");
}

$query = "SELECT * FROM coaches ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$total = mysqli_num_rows($result);

$healthy = mysqli_query($conn,"SELECT * FROM coaches WHERE status='Healthy'");
$warning = mysqli_query($conn,"SELECT * FROM coaches WHERE status='Warning'");
$critical = mysqli_query($conn,"SELECT * FROM coaches WHERE status='Critical'");
$maintenance = mysqli_query($conn,"SELECT * FROM coaches WHERE status='Maintenance'");

?>

<!DOCTYPE html>
<html>
<head>
<title>Coach Management | AI Railway Coach Simulator V3.0</title>

<link rel="stylesheet" href="coach.css">

</head>

<body>

<div class="header">

<h1>🚆 Coach Management Module</h1>

<p>
AI Railway Coach Failure Simulator V3.0
</p>

</div>


<div class="top-buttons">

<a href="add.php">
<button class="add-btn">
➕ Add Coach
</button>
</a>

<a href="/ICF_RAILWAY_COACH_FAILURE_SIMULATOR/dashboard.php">
<button class="back-btn">
⬅ Dashboard
</button>
</a>

</div>



<div class="stats">


<div class="card blue">

<h2><?php echo $total; ?></h2>
<p>Total Coaches</p>

</div>


<div class="card green">

<h2><?php echo mysqli_num_rows($healthy); ?></h2>
<p>Healthy</p>

</div>


<div class="card yellow">

<h2><?php echo mysqli_num_rows($warning); ?></h2>
<p>Warning</p>

</div>


<div class="card red">

<h2><?php echo mysqli_num_rows($critical); ?></h2>
<p>Critical</p>

</div>


<div class="card orange">

<h2><?php echo mysqli_num_rows($maintenance); ?></h2>
<p>Maintenance</p>

</div>


</div>



<div class="coach-container">


<h2>Coach Database</h2>


<input type="text" 
id="search"
placeholder="🔍 Search Coach Number..."
onkeyup="searchCoach()">



<table>


<tr>

<th>ID</th>
<th>Coach Number</th>
<th>Type</th>
<th>Train No</th>
<th>Location</th>
<th>Health</th>
<th>Status</th>
<th>Action</th>

</tr>



<?php

while($row=mysqli_fetch_assoc($result))
{

?>


<tr>


<td>
<?php echo $row['id']; ?>
</td>


<td>
🚆 <?php echo $row['coach_number']; ?>
</td>


<td>
<?php echo $row['coach_type']; ?>
</td>


<td>
<?php echo $row['train_number']; ?>
</td>


<td>
<?php echo $row['location']; ?>
</td>


<td>

<div class="health">

<span style="width:
<?php echo $row['health_score']; ?>%">
</span>

</div>

<?php echo $row['health_score']; ?>%

</td>



<td>


<?php

$status=$row['status'];


if($status=="Healthy")
{
echo "<span class='status green-text'>🟢 Healthy</span>";
}

elseif($status=="Warning")
{
echo "<span class='status yellow-text'>🟡 Warning</span>";
}

elseif($status=="Critical")
{
echo "<span class='status red-text'>🔴 Critical</span>";
}

else
{
echo "<span class='status orange-text'>🔧 Maintenance</span>";
}


?>


</td>



<td>

<a href="view.php?id=<?php echo $row['id']; ?>">
<button class="view">
View
</button>
</a>


<a href="edit.php?id=<?php echo $row['id']; ?>">
<button class="edit">
Edit
</button>
</a>


<a href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this coach?');">

<button class="delete">
Delete
</button>

</a>


</td>



</tr>


<?php

}

?>


</table>


</div>



<script src="coach.js"></script>

</body>

</html>