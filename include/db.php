<?php

$server = "localhost";
$user_name = "root";
$pass = "";
$db_name = "sb admin 2";

$conn = new mysqli($server, $user_name, $pass, $db_name);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
//للعرض جميع البيانات من جدول المستخدمين
// $result=$conn->query("SELECT * FROM users");
// while($row=$result->fetch_assoc()){
//     echo $row['id']." ".$row['username']." ".$row['email']."<br>";
// }
?>