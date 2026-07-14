<?php

require_once __DIR__ . "/../../config/config.php";

if (!isset($conn) || !$conn) {
    $conn = mysqli_connect('localhost', 'root', '', 'Railway_Coach_Failure_Simulator');
    if (!$conn) {
        die('Database connection failed: ' . mysqli_connect_error());
    }
}

if(isset($_POST['submit'])){


$coach_number = $_POST['coach_number'];
$coach_type = $_POST['coach_type'];
$category = $_POST['category'];
$manufacture_year = $_POST['manufacture_year'];
$workshop = $_POST['workshop'];
$train_number = $_POST['train_number'];
$location = $_POST['location'];
$inspection_date = $_POST['inspection_date'];
$maintenance_date = $_POST['maintenance_date'];
$health_score = $_POST['health_score'];
$status = $_POST['status'];
$risk_level = $_POST['risk_level'];



$query="INSERT INTO coaches

(
coach_number,
coach_type,
category,
manufacture_year,
workshop,
train_number,
location,
inspection_date,
maintenance_date,
health_score,
status,
risk_level

)

VALUES

(
'$coach_number',
'$coach_type',
'$category',
'$manufacture_year',
'$workshop',
'$train_number',
'$location',
'$inspection_date',
'$maintenance_date',
'$health_score',
'$status',
'$risk_level'

)";


$result=mysqli_query($conn,$query);



if($result){

echo "
<script>
alert('🚆 Coach Added Successfully');
window.location='index.php';
</script>
";

}

else{

echo "Database Error : ".mysqli_error($conn);

}



}


?>



<!DOCTYPE html>

<html>

<head>

<title>
Add Coach | AI Railway Coach Simulator V3.0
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
margin-bottom:25px;

}



input,select{

width:100%;
padding:12px;
margin:10px 0;

border-radius:8px;
border:1px solid #ccc;

font-size:15px;

}



.submit-btn{

background:#00c853;
color:white;
width:100%;
padding:14px;
font-size:18px;

}



.back{

display:block;
margin-top:15px;
text-align:center;

}


</style>


</head>



<body>



<div class="header">

<h1>
➕ Add New Railway Coach
</h1>

<p>
AI Railway Coach Failure Simulator V3.0
</p>

</div>




<div class="form-box">


<h2>
Coach Information
</h2>



<form method="POST">



<input 
type="text"
name="coach_number"
placeholder="Coach Number"
required>



<input 
type="text"
name="coach_type"
placeholder="Coach Type (LHB/ICF)"
required>



<input 
type="text"
name="category"
placeholder="Category (AC, Sleeper, General)"
required>



<input 
type="number"
name="manufacture_year"
placeholder="Manufacturing Year"
required>



<input 
type="text"
name="workshop"
placeholder="Manufacturing Workshop"
value="ICF Chennai"
required>



<input 
type="text"
name="train_number"
placeholder="Train Number"
required>



<input 
type="text"
name="location"
placeholder="Current Location"
required>



<label>
Last Inspection Date
</label>

<input 
type="date"
name="inspection_date"
required>



<label>
Next Maintenance Date
</label>

<input 
type="date"
name="maintenance_date"
required>



<input 
type="number"
name="health_score"
placeholder="Coach Health Score (%)"
min="0"
max="100"
required>




<select name="status">

<option>
Healthy
</option>

<option>
Warning
</option>

<option>
Critical
</option>

<option>
Maintenance
</option>

</select>





<select name="risk_level">


<option>
Low
</option>


<option>
Medium
</option>


<option>
High
</option>


</select>





<button 
class="submit-btn"
name="submit">

🚆 Add Coach

</button>



</form>



<a class="back" href="index.php">

⬅ Back to Coach Dashboard

</a>



</div>



</body>

</html>