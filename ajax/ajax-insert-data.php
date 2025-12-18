<?php
include('connection.php');

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$designation = $_POST['designation'];
$join_date = date('Y-m-d', strtotime($_POST['join_date']));
//echo $join_date;
//check duplicate eamil
$checkEmail = mysqli_query($conn,"SELECT id from employee WHERE email = '$email'");
$checkPhone = mysqli_query($conn,"SELECT id from employee WHERE phone = '$phone'");

 $imageName ="";
 if (!empty($_FILES['image']['name'])) {

    $imageName = time() . '_' . $_FILES['image']['name'];
    $uploadDir ="uploads/";
    if(!is_dir($uploadDir)){
        mkdir($uploadDir, 0777, true);
    }
    $target = $uploadDir. $imageName;
    //echo $imageName;
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
}


if(mysqli_num_rows($checkEmail) > 0){
    echo 'email_error';
}else if(mysqli_num_rows($checkPhone) > 0){
    echo 'phone_error';
}
else{
    $sql = "INSERT INTO employee (name, email, phone, designation,date_joined, photo)
        VALUES ('$name', '$email', '$phone', '$designation', '$join_date','$imageName')";
    //echo $sql;
    if(mysqli_query($conn, $sql)){
        echo 1;

    }else{
        echo 0;
    }
}

