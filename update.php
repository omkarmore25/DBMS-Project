<?php
include 'dp.php';

$ssn = $_POST['ssn'];
$salary = $_POST['salary'];

$sql = "UPDATE employee
        SET salary='$salary'
        WHERE ssn='$ssn'";

if ($conn->query($sql)) {
    echo "Record updated successfully";
} else {
    echo "Error";
}

echo "<br><br><a href='index.html'>Back</a>";
?>
