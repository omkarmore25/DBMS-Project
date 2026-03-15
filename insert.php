<?php
include 'dp.php';

$ssn = $_POST['ssn'];
$salary = $_POST['salary'];
$dno = $_POST['dno'];

$sql = "INSERT INTO employee (ssn, salary, dno) VALUES ('$ssn', '$salary', '$dno')";

if ($conn->query($sql)) {
    echo "Record inserted successfully";
} else {
    echo "Error";
}
echo "<br><br><a href= index.html>Back</a>";
?>
