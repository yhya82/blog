<?php 
include "connect.php";

$id=$_GET['id'];
$sql="DELETE FROM blog WHERE id=$id";

if($conn->query($sql)){
    header("location: read.php");
    exit;
}else{
    echo "error".$conn->error;
}

?>