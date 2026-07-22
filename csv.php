<?php
include "db.php";

header('content-type:text/csv');
header('content-disposition:attachent; filename=user.csv');

$output=fopen('php://output','w');
fputcsv($output,array('id','name','email','age','balance'));
$result=$conn->query("select * from users");
while($row=$result->fetch_assoc()){
    fputcsv($output,$row);
}
?>