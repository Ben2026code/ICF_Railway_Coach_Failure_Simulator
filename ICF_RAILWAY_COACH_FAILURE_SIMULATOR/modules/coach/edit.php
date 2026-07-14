<?php

// include the project config (move two levels up from modules/coach)
// include project config; use require_once for a hard failure if missing
require_once __DIR__ . '/../../config/config.php';

if (!isset($conn) || !$conn) {
    if (defined('DB_HOST') && defined('DB_USER') && defined('DB_PASS') && defined('DB_NAME')) {
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if (!$conn) {
            die('Database connection failed: ' . mysqli_connect_error());
        }
    } else {
        die('Database connection not found.');
    }
}

$id=$_GET['id'];


$query="SELECT * FROM coaches WHERE id='$id'";

$result=mysqli_query($conn,$query);

$row=mysqli_fetch_assoc($result);



if(isset($_POST['update'])){


$coach_number=$_POST['coach_number'];
$coach_type=$_POST['coach_type'];
$category=$_POST['category'];
$manufacture_year=$_POST['manufacture_year'];
$workshop=$_POST['workshop'];
$train_number=$_POST['train_number'];
$location=$_POST['location'];

$inspection_date=$_POST['inspection_date'];
$maintenance_date=$_POST['maintenance_date'];

$health_score=$_POST['health_score'];

$status=$_POST['status'];

$risk_level=$_POST['risk_level'];




$sql="UPDATE coaches SET

coach_number='$coach_number',

coach_type='$coach_type',

category='$category',

manufacture_year='$manufacture_year',

workshop='$workshop',

train_number='$train_number',

location='$location',

inspection_date='$inspection_date',

maintenance_date='$maintenance_date',

health_score='$health_score',

status='$status',

risk_level='$risk_level'


WHERE id='$id'";



if (isset($conn) && $conn) {
	if(mysqli_query($conn,$sql)){


		echo "

<script>

alert('✅ Coach Updated Successfully');

window.location='index.php';

</script>

";


	}


	else{

		echo mysqli_error($conn);

	}
} else {
	echo 'Database connection not found.';
}

}







?>



<!DOCTYPE html>

<html>


<head>


<title>
Edit Coach | AI Railway Coach Simulator V3.0
</title>


<link rel="stylesheet" href="coach.css">



<style>


.form-box{


width:70%;

margin:40px auto;

background:white;

color:#222;

padding:30px;

border-radius:20px;


}



.form-box h2{

text-align:center;

color:#004d8c;

}



input,select{


width:100%;

padding:12px;

margin:10px 0;

border-radius:8px;

border:1px solid #ccc;


}



.update-btn{


background:#1565c0;

color:white;

width:100%;

padding:14px;

font-size:18px;


}



</style>



</head>



<body>



<div class="header">


<h1>
✏️ Edit Railway Coach
</h1>


<p>
AI Railway Coach Failure Simulator V3.0
</p>


</div>





<div class="form-box">


<h2>
Update Coach Details
</h2>




<form method="POST">



<input 
type="text"
name="coach_number"
value="<?php echo $row['coach_number']; ?>"
required>



<input 
type="text"
name="coach_type"
value="<?php echo $row['coach_type']; ?>"
required>



<input 
type="text"
name="category"
value="<?php echo $row['category']; ?>"
required>




<input 
type="number"
name="manufacture_year"
value="<?php echo $row['manufacture_year']; ?>"
required>




<input 
type="text"
name="workshop"
value="<?php echo $row['workshop']; ?>"
required>




<input 
type="text"
name="train_number"
value="<?php echo $row['train_number']; ?>"
required>




<input 
type="text"
name="location"
value="<?php echo $row['location']; ?>"
required>





<label>
Inspection Date
</label>

<input 
type="date"
name="inspection_date"
value="<?php echo $row['inspection_date']; ?>"
required>





<label>
Maintenance Date
</label>


<input 
type="date"
name="maintenance_date"
value="<?php echo $row['maintenance_date']; ?>"
required>





<input 
type="number"
name="health_score"
min="0"
max="100"
value="<?php echo $row['health_score']; ?>"
required>





<select name="status">


<option <?php if($row['status']=="Healthy") echo "selected"; ?>>
Healthy
</option>


<option <?php if($row['status']=="Warning") echo "selected"; ?>>
Warning
</option>


<option <?php if($row['status']=="Critical") echo "selected"; ?>>
Critical
</option>


<option <?php if($row['status']=="Maintenance") echo "selected"; ?>>
Maintenance
</option>


</select>






<select name="risk_level">


<option <?php if($row['risk_level']=="Low") echo "selected"; ?>>
Low
</option>


<option <?php if($row['risk_level']=="Medium") echo "selected"; ?>>
Medium
</option>


<option <?php if($row['risk_level']=="High") echo "selected"; ?>>
High
</option>


</select>






<button 
class="update-btn"
name="update">

💾 Update Coach

</button>



</form>




<br>


<center>

<a href="index.php">

⬅ Back to Coach Dashboard

</a>

</center>




</div>



</body>


</html>