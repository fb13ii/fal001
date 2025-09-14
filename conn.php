<?php
$host = "localhost";    
$user = "root";          
$password = "";        
$dbname = "S910";

$conn = new mysqli($host, $user, $password, $dbname);


if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
?>
