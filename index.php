<!DOCTYPE html>
<html>
<head>
	<title>Đặt lịch hẹn</title>
</head>
<body>
	<h1>Đặt lịch hẹn</h1>
	<form method="post" action="submit.php">
		<label for="name">Họ tên:</label>
		<input type="text" name="name" required><br><br>
		<label for="email">Email:</label>
		<input type="email" name="email" required><br><br>
		<label for="phone">Số điện thoại:</label>
		<input type="tel" name="phone" required><br><br>
		<label for="date">Ngày:</label>
		<input type="date" name="date" required><br><br>
		<label for="time">Giờ:</label>
		<input type="time" name="time" required><br><br>
		<input type="submit" name="submit" value="Đặt lịch">
	</form>
</body>
</html>