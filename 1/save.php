<?php
$conn = mysqli_connect("localhost","root","","appointment_db");

if (!$conn) {
    die("Connection failed:" . mysqli_connect_error());
}

$name           = $_POST['name'];
$phone          = $_POST['Phone'];
$email          = $_POST['Email'];
$contact        = isset($_POST['contact']) ? $_POST['contact'] : '';
$line_id        = isset($_POST['line_id']) ? $_POST['line_id'] : '';
$phone_number   = isset($_POST['phone_number']) ? $_POST['phone_number'] : '';
$date           = $_POST['date'];
$time           = $_POST['time'];
$doctor         = $_POST['doctor'];
$center_beauty  = $_POST['center_beauty'];
$center_general = $_POST['center_general'];
$symptom        = $_POST['symptom'];

$selected_center = !empty($center_beauty) ? $center_beauty : $center_general;

$check = mysqli_query($conn, "
    SELECT * FROM appointments 
    WHERE appointment_date = '$date'
    AND appointment_time = '$time'
    AND (
        (center_beauty != '' AND center_beauty = '$center_beauty')
        OR 
        (center_general != '' AND center_general = '$center_general')
    )
");

if (mysqli_num_rows($check) > 0) {
    echo "ช่วงเวลาดังกล่าวไม่สามารถทำนัดหมายได้";
    mysqli_close($conn);
    exit();
}

$sql = "INSERT INTO appointments
        (name, phone, email, contact_channel, line_id, phone_number, appointment_date, appointment_time, doctor, center_beauty, center_general, symptom)
        VALUES 
        ('$name','$phone','$email','$contact','$line_id','$phone_number','$date','$time','$doctor','$center_beauty','$center_general','$symptom')";

if ($conn->query($sql)) {
    echo "นัดหมายสำเร็จแล้ว";
} else {
    echo "Error" . $conn->error;
}

mysqli_close($conn);
?>