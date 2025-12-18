<?php

include('ajax/connection.php');

$file_name = 'employee_'.date('Ymd_His').'.csv';

// Set headers
header('Content-Type: text/csv; charset=utf-8');
header("Content-Disposition: attachment; filename=$file_name");

// Create file pointer
$output = fopen('php://output', 'w');

// Column headings
fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'Designation','Date of Join','Profile Image']);

// Fetch data
$query = "SELECT id, name, email, phone, designation, date_joined , photo FROM employee";
$result = mysqli_query($conn, $query);

// Output rows
while ($row = mysqli_fetch_assoc($result)) {
    $date = date('d-m-Y', strtotime($row['date_joined']));
    //echo $date;
    fputcsv($output, [
        $row['id'],
        $row['name'],
        $row['email'],
        $row['phone'],
        $row['designation'],
        $date,
        $row['photo']
    ]);
}

fclose($output);
exit;