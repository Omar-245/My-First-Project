<?php
// to connect to the database
$conn=mysqli_connect('localhost','root','','project');

//To check if the database connected succesfully or not

if(!$conn){
    echo 'Error: ' . mysqli_connect_error();
}


