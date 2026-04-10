<?php
header("Content-Type: application/json"); 
$conn = mysqli_connect("localhost", "root", "", "appointment_db");

$sql = "SELECT * FROM appointments";
$result = mysqli_query($conn, $sql);

$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row; 
}

echo json_encode($data);
mysqli_close($conn);
?>