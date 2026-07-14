<?php

// AI Railway Coach Failure Simulator V3.0
// Database Connection


$host = "localhost";

$username = "root";

$password = "";

$database = "Railway_Coach_Failure_Simulator";



// Create Connection

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);



// Check Connection

if(!$conn){

    die(
        "Database Connection Failed : "
        . mysqli_connect_error()
    );

}


?>