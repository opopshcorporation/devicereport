<?php 

$db = new PDO("mysql:host=localhost;dbname=analytics_data", "root", "");

$query = $db -> query("SELECT * FROM reports WHERE 1; ");
$reports = $query -> fetchAll(PDO::FETCH_ASSOC);
$n_reports = 0;
$positive_reports = 0;

foreach ($reports as $report)
{
	$n_reports++;

	if ($report['positive'] == "1")
	{
		$positive_reports++;
	}

}

try
{
	$positive_percent  = $positive_reports / $n_reports * 100;
}

catch (DivisionByZeroError $e)
{
	$positive_percent = 100;
}

?>

<!DOCTYPE html>
<html lang="ru">
	<head>
		<meta charset="utf-8">
		<title>DeviceReport</title>
		<link rel="stylesheet" href="/style.css">
	</head>
	<body>
		<header>
			<h1>
				Добро пожаловать!
			</h1>
			<p>На нашем сайте вы сможете узнать об актуальных проблемах в сфере девайсов, а также поделиться с нами отзывом или мнением.</p>
		</header>
		<nav>
			<a href="/report.php">Отправить отзыв</a>
			<a href="/problems.php">Актуальные проблемы устройств</a>
		</nav>
		<main>
			<h2>
				Некоторая информация: 
			</h2>
			<p>Около <b><?php echo round($positive_percent, 2); ?>%</b> людей в данный момент довольны работой своих устройств.</p>
		</main>
		<p>Посмотреть подробную статистику можно <a href="/problems.php">здесь</a>.</p>
		<aside>
			<i>(C)2021-2026 Opopsh Corporation<i>
		</aside>
	</body>
</html>