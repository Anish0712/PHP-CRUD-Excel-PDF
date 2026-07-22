<?php
$servername="localhost";
$username="root";
$password="";
$db_name="test2";

$conn=new mysqli($servername,$username,$password,$db_name);

if(!$conn){
    echo "Db not connected";
}
?>