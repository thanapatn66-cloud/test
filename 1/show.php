<?php
/*$conn = mysqli_connect("localhost", "root", "", "appointment_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM appointments";
$result = mysqli_query($conn, $sql);

echo "<table border='1'>";
echo "<tr>
        <th>Name Lastname</th>
        <th>Phone Number</th>
        <th>Email</th>
        <th>Contact Channel</th>
        <th>Line ID</th>
        <th>Phone Number</th>
        <th>Appointment Date</th>
        <th>Appointment Time</th>
        <th>Doctor</th>
        <th>Center Beauty</th>
        <th>Center General</th>
        <th>Initial Symptoms</th>
    </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row["name"] . "</td>";
    echo "<td>" . $row["phone"] . "</td>";
    echo "<td>" . $row["email"] . "</td>";
    echo "<td>" . $row["contact_channel"] . "</td>";
    echo "<td>" . $row["line_id"] . "</td>";
    echo "<td>" . $row["phone_number"] . "</td>";
    echo "<td>" . $row["appointment_date"] . "</td>";
    echo "<td>" . $row["appointment_time"] . "</td>";
    echo "<td>" . $row["doctor"] . "</td>";
    echo "<td>" . $row["center_beauty"] . "</td>";
    echo "<td>" . $row["center_general"] . "</td>";
    echo "<td>" . $row["symptom"] . "</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($conn);*/
?>