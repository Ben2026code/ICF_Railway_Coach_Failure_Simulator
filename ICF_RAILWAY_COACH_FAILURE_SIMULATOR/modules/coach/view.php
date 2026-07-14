<?php

require_once __DIR__ . "/../../config/config.php";

if (!isset($conn) || !$conn) {
    $conn = mysqli_connect('localhost', 'root', '', 'Railway_Coach_Failure_Simulator');
    if (!$conn) {
        die('Database connection failed: ' . mysqli_connect_error());
    }
}

$row = [];

if(isset($_GET['id'])){

    $id = mysqli_real_escape_string($conn, $_GET['id']);

    $query = "SELECT * FROM coaches WHERE id='$id'";

    $result = mysqli_query($conn, $query);

    $row = mysqli_fetch_assoc($result) ?: [];

}

?>

<!DOCTYPE html>

<html>

<head>

<title>
Coach Profile | AI Railway Coach Simulator V3.0
</title>

<link rel="stylesheet" href="coach.css">


<style>


.profile-box{

width:80%;
margin:40px auto;

background:white;

color:#222;

padding:30px;

border-radius:20px;

box-shadow:0 10px 30px rgba(0,0,0,.3);

}



.profile-title{

text-align:center;

color:#004d8c;

margin-bottom:25px;

}



.details{

display:grid;

grid-template-columns:repeat(2,1fr);

gap:15px;

}



.detail-card{

background:#e3f2fd;

padding:15px;

border-radius:10px;

}



.ai-box{

margin-top:25px;

background:#061b3a;

color:white;

padding:25px;

border-radius:15px;

}



.health-bar{

height:20px;

background:#ddd;

border-radius:20px;

overflow:hidden;

}



.health-fill{

height:100%;

background:#00c853;

width:<?php echo isset($row['health_score']) ? intval($row['health_score']) : 0; ?>%;





.back-btn{

margin-top:20px;

background:#1565c0;

color:white;

}


</style>


</head>



<body>


<div class="header">

<h1>
🚆 Coach Profile
</h1>

<p>
AI Railway Coach Failure Simulator V3.0
</p>

</div>



<div class="profile-box">


<h2 class="profile-title">

Coach Number :
<?php echo $row['coach_number']; ?>

</h2>



<div class="details">



<div class="detail-card">

<b>Coach Type</b><br>

<?php echo $row['coach_type']; ?>

</div>



<div class="detail-card">

<b>Category</b><br>

<?php echo $row['category']; ?>

</div>



<div class="detail-card">

<b>Manufacturing Year</b><br>

<?php echo $row['manufacture_year']; ?>

</div>



<div class="detail-card">

<b>Workshop</b><br>

<?php echo $row['workshop']; ?>

</div>



<div class="detail-card">

<b>Train Number</b><br>

<?php echo $row['train_number']; ?>

</div>



<div class="detail-card">

<b>Current Location</b><br>

<?php echo $row['location']; ?>

</div>



<div class="detail-card">

<b>Last Inspection</b><br>

<?php echo $row['inspection_date']; ?>

</div>



<div class="detail-card">

<b>Next Maintenance</b><br>

<?php echo $row['maintenance_date']; ?>

</div>



</div>





<h3 style="margin-top:25px">

Coach Health Score

</h3>


<div class="health-bar">

<div class="health-fill">

</div>

</div>


<center>

<h2>

<?php echo $row['health_score']; ?>%

</h2>

</center>






<div class="ai-box">


<h2>
🤖 AI Maintenance Analysis
</h2>


<br>



<?php


$health=$row['health_score'];


if($health>=85){

echo "

<h3>
🟢 System Status: Healthy
</h3>

<p>
AI Prediction:
Coach performance is stable.
Continue regular inspection schedule.
</p>

";


}


elseif($health>=60){


echo "

<h3>
🟡 System Status: Warning
</h3>

<p>
AI Prediction:
Minor degradation detected.
Schedule preventive maintenance.
</p>

";


}


else{


echo "

<h3>
🔴 System Status: Critical
</h3>


<p>
AI Prediction:
High probability of component failure.
Immediate inspection recommended.
</p>


";


}


?>



<br>


<b>
Failure Risk Level :
</b>

<?php echo $row['risk_level']; ?>



</div>





<a href="index.php">

<button class="back-btn">

⬅ Back

</button>

</a>



</div>



</body>

</html>