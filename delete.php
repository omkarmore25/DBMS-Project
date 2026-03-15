<?php
include 'dp.php';

$ssn = $_GET['ssn'];

$conn->query("DELETE FROM employee WHERE ssn = '$ssn'");

echo "Record deleted successfully<br>";
echo "<a href='view.php'>Back</a>";
?>
