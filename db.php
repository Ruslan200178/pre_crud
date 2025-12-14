<?php

$connection=mysqli_connect("localhost", "root", "", "crud_system");

if(!$connection){
    die("DB coneection failed:". mysqli_connect_error());
}
?>

