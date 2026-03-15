<?php
$conn = new mysqli("localhost", "root", "", "dbms_exam");

if ($conn->connect_error) {
    die("Connection failed");
}
?>
