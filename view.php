<link rel="stylesheet" href="style.css">
<?php
include 'dp.php';

$result = $conn->query("SELECT * FROM employee");

echo "<h2>Employee Records</h2>";

echo "<table border='1' cellpadding='5'>
        <tr>
            <th>SSN</th>
            <th>Salary</th>
            <th>Dept No</th>
            <th>Action</th>
        </tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['ssn']."</td>";
    echo "<td>".$row['salary']."</td>";
    echo "<td>".$row['dno']."</td>";
    echo "<td>
            <a href='delete.php?ssn=".$row['ssn']."'>
                Delete
            </a>
          </td>";
    echo "</tr>";
}

echo "</table>";

echo "<br><br><button> <a href = 'index.html'>Back</a></button>";
?>
