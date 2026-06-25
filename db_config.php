
<?php
$host = "localhost";
$username = "root"; 
$password = "Zeo@1523";  
$dbname = "cms_db";

$conn = new mysqli($host, $username, $password, $dbname);
// 
// $conn = mysqli_connect($host,$username,$password,$dbname)
//
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
