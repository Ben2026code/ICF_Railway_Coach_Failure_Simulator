<?php

require_once __DIR__ . "/../../config/config.php";

if (!isset($conn) && isset($con)) {
    $conn = $con;
}

if (!isset($conn)) {
    echo "
<script>
alert('❌ Database connection not available');
window.location='index.php';
</script>
";
    exit;
}

if(isset($_GET['id'])){


$id=$_GET['id'];



$query="DELETE FROM coaches WHERE id='$id'";



$result=mysqli_query($conn,$query);



if($result){


echo "

<script>

alert('🗑️ Coach Deleted Successfully');

window.location='index.php';

</script>

";


}

else{


echo "

<script>

alert('❌ Unable to Delete Coach');

window.location='index.php';

</script>

";


}



}

else{


header("location:index.php");


}


?>