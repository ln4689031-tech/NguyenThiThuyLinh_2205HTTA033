<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Danh sách sinh viên</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
</head>
<body>
<?php
	require_once "db.php";
	$db = new DbHelper();
	$sql = "SELECT * FROM students";
	$students = $db->select($sql);
?>
<div class="container p-3">
	<div class="card">
		<div class="card-header text-center text-primary">
			<h3>Danh sách sinh viên</h3>
		</div>
		<div class="card-body">
			<table class="table table-bordered table-striped">
				<tr>
					<th>Họ tên</th>
					<th>Ngày sinh</th>
					<th>Giới tính</th>
					<th>Quốc gia</th>
					<th>Lớp</th>
					<th>Hành động</th>
				</tr>

				<?php foreach ($students as $s): ?>
				<tr>
					<td><?= htmlspecialchars($s->name) ?></td>
					<td><?= htmlspecialchars($s->birthday) ?></td>
					<td><?= htmlspecialchars($s->gender) ?></td>
					<td><?= htmlspecialchars($s->country) ?></td>
					<td><?= htmlspecialchars($s->class) ?></td>
					<td>
						<a href="#" class="btn btn-sm btn-outline-warning">✏️</a>
						<a href="#" class="btn btn-sm btn-outline-danger">🗑️</a>
					</td>
				</tr>
				<?php endforeach; ?>
			</table>
		</div>
		<div class="card-footer text-end">
			<a href="newstudentinput.php" class="btn btn-primary">➕ Thêm sinh viên</a>
			<a href="userlist.php" class="btn btn-secondary">⬅ Quay lại users</a>
		</div>
	</div>
</div>

<script src="js/bootstrap.min.js"></script>
</body>
</html>