<?php
include('connection.php');
$id = $_POST['id'];

if(!empty($_POST['image'])){
    unlink("ajax/uploads/".$_POST['image']);
}

$sql = "DELETE FROM employee WHERE id = $id";

if(mysqli_query($conn,$sql)){
    echo 1;
}else{
    echo 0;
}

mysqli_close($conn);