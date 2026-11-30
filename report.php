<!DOCTYPE html>
<html lang="ru">
	<head>
		<meta charset="utf-8">
		<title>DeviceReport</title>
		<link rel="stylesheet" href="/style.css">
	</head>
	<body>
		<h1>Заполните форму.</h1>
		<main>
			<form method="post" action="/handler.php">
				<input name="problem" placeholder="Опишите ситуацию кратко"><br><br>
				<select name="device">
					<option value="universal" selected>Выберите ваше устройство</option>
					<option value="pc">ПК(может относиться и к ноутбуку)</option>
					<option value="laptop">Ноутбук</option>
					<option value="mobile">Мобильный телефон(может относиться и к планшету)</option>
					<option value="tablet">Планшет</option>
					<option value="watch">Часы</option>
					<option value="tv">Телевизор</option>
				</select><br><br>
				<p>Довольны ли вы ситуацией в мире девайсов?</p> <input type="checkbox" name="positive"><br><br>
				<input type="reset">
				<input type="submit"><br><br>
			</form>
		</main>
	</body>
</html>