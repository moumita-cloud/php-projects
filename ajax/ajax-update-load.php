
<?php
include('connection.php');

    $id = $_POST['id'];
    $sql = "SELECT * from employee WHERE id = $id";

    $result = mysqli_query($conn,$sql);
    
    $output = '';

    if($result){
        while($row = mysqli_fetch_assoc($result)){
            $output .="<div class='form-group'>
                    <label for=''>Name</label>
                    <input type='text'  class='form-control' id='edit_name' value='{$row['name']}'>
                    <input type='hidden' id='edit-id' value='{$row['id']}'>
                    <span class='text-danger' id='name-error'></span>
                </div>
                <div class='form-group'>
                    <label for=''>Email</label>
                    <input type='email'  class='form-control' id='edit_email' value='{$row['email']}'>
                    <span class='text-danger' id='email-error'></span>
                </div>
                <div class='form-group'>
                    <label for=''>Phone</label>
                    <input type='text'  class='form-control' id='edit_phone' value='{$row['phone']}'>
                    <span class='text-danger' id='phone-error'></span>
                </div>
                <div class='form-group'>
                    <label for=''>Designation</label>
                    <input type='text' class='form-control' id='edit_designation' value='{$row['designation']}'>
                    <span class='text-danger' id='designation-error'></span>
                </div>
                <div class='form-group'>
                    <label for=''>Date of Join</label>
                    <input type='text' class='form-control' id='edit_date' value='{$row['date_joined']}'>
                    <span class='text-danger' id='date-error'></span>
                </div>
                <div class='form-group'>
                    <label for=''>Upload File</label>
                    <input type='file' class='form-control' id='edit-image' >";?>
                    <?php if(!empty($row['photo'])){

                    $output .="<img src='ajax/uploads/{$row['photo']}' width='50px' height='50px'>";}?>
                    <?php $output .="<span class='photo-error text-danger' id='photo-error'></span>
                    <input type='hidden' id='prev_img' value='{$row['photo']}'> 
                </div>
                ";
                
        }

        echo $output;
    }

  


    ?>