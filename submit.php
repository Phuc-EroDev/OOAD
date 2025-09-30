<?php
// kết nối csdl
$conn = mysqli_connect("localhost", "root", "", "Calender");

// kiểm tra kết nối
if (!$conn) {
	die("Kết nối đến cơ sở dữ liệu thất bại: " . mysqli_connect_error());
}

// lấy dũ liệu từ biểu mẫu lịch hẹn
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$date = mysqli_real_escape_string($conn, $_POST['date']);
$time = mysqli_real_escape_string($conn, $_POST['time']);

// tạo truy vấn
$sql = "INSERT INTO Calender.calender (name, email, phone, date, time) VALUES ('$name', '$email', '$phone', '$date', '$time')";

// thực thi truy vấn
if (mysqli_query($conn, $sql)) {
	echo "Lịch hẹn đã được đặt thành công.";
} else {
	echo "Đặt lịch hẹn thất bại: " . mysqli_error($conn);
}

// đóng kết nối
mysqli_close($conn);
?>