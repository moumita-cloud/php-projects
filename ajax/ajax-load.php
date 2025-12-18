<?php
include('connection.php');

$limit = 5;
$page = isset($_POST['page_no']) ? $_POST['page_no'] : 1;
$search = isset($_POST['search_value']) ? $_POST['search_value'] : '';

$column = $_POST['column_data'] ? $_POST['column_data'] : 'id';
$order  = $_POST['order_data'] ? $_POST['order_data'] : 'asc';

$allowedColumns = ['id', 'name', 'email'];
if(!in_array($column, $allowedColumns)){
    $column = 'id';
}

$order = ($order === 'desc') ? 'DESC' : 'ASC';

$page = max($page, 1);
$offset = ($page-1) * $limit;

if(!empty($search)){
    $sql ="SELECT * from employee WHERE name LIKE '%{$search}%' OR email LIKE '%{$search}%' ORDER BY $column $order LIMIT $offset, $limit";
}else{
    $sql ="SELECT * from employee  ORDER BY $column $order LIMIT $offset, $limit";
}


$result= mysqli_query($conn,$sql) or die('Query Failed');

$output = "";
if(mysqli_num_rows($result) > 0){

    $output .="<table class='table table-bordered'>
                <thead>
                    <tr>
                        <th scope='col'><a href='#' class='sort' data-column='id' data-order='asc'>ID</a></th>
                        <th>Profile Image</th>
                        <th scope='col'><a href='#' class='sort' data-column='name' data-order='asc'>Name</a></th>
                        <th scope='col'><a href='#' class='sort' data-column='email' data-order='asc'>Email</a></th>
                        <th scope='col'>Phone</th>
                        <th scope='col'>Designation</th>
                        <th scope='col'>Date of Join</th>
                        <th>Action</th>
                    </tr>
                </thead> 
                <tbody>";

    while($row = mysqli_fetch_assoc($result)){
        $date = date('d-m-Y', strtotime($row['date_joined']));
        $output .="<tr>
            <th>{$row['id']}</th><th>";?><?php if(!empty($row['photo'])){
            $output .="<img src='ajax/uploads/{$row['photo']}' width='50px' height='50px'>";}?><?php 
             $output .="</th><th>{$row['name']}</th><th>{$row['email']}</th><th>{$row['phone']}</th><th>{$row['designation']}</th><th>$date</th>
            <th>
                <button type='button' class='btn btn-primary edit-modal' data-bs-toggle='modal' data-bs-target='#editModal' data-eid='{$row['id']}'>Edit</button>
                <button type='button' class='btn btn-danger delete-modal' data-bs-toggle='modal' data-bs-target='#deleteModal' data-id='{$row['id']}' data-img='{$row['photo']}'>Delete</button>
            </th>
            </tr>";
    }

    $output .="</tbody></table>";

    if(!empty($search)){
        $total_sql = "SELECT count(id) as total_count from employee WHERE name LIKE '%{$search}%' OR email LIKE '%{$search}%'  ORDER BY $column $order";
    }else{
        $total_sql = "SELECT count(id) as total_count from employee";
    }
    $count_result= mysqli_query($conn, $total_sql);
    $total_row = mysqli_fetch_assoc($count_result);
    $total_pages = ceil($total_row['total_count'] / $limit);
    //echo $total_pages;
    $output .= "<nav><ul class='pagination justify-content-center'>";

    for($i = 1; $i<=$total_pages; $i++){
        $active = ($i == $page) ? "active" : '';

        $output .="<li class='page-item $active'><a id='$i' class='page-link' href=''>$i</a></li>";
    }

    $output .= "</nav></ul>";

    echo $output;

  mysqli_close($conn);
}else{
    echo $output .='<div class="row">No record Found</div>';
}