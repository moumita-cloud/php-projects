<?php
include('connection.php');
$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$designation = $_POST['designation'];
$join_date = date('Y-m-d', strtotime($_POST['join_date']));
$old_image = $_POST['prev_img'];

$imageName = $old_image;
 if (!empty($_FILES['image']['name'])) {

    if (!empty($old_image) && file_exists("ajax/uploads/".$old_image)) {
        unlink("ajax/uploads/".$oldImage);
    }

    $imageName = time() . '_' . $_FILES['image']['name'];
    $uploadDir ="uploads/";
    if(!is_dir($uploadDir)){
        mkdir($uploadDir, 0777, true);
    }
    $target = $uploadDir. $imageName;
   move_uploaded_file($_FILES['image']['tmp_name'], $target);
}


$sql = "UPDATE employee SET name='{$name}', email='{$email}', phone='{$phone}', designation='{$designation}', date_joined ='{$join_date}', photo='{$imageName}' WHERE id = {$id}";
//echo $sql;
echo mysqli_query($conn,$sql) ? 1 : 0;

mysqli_close($conn);