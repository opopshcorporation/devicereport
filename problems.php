<?php

$show_all = $_GET["show_all"] ?? "";

function build_row($device)
{
	$device = htmlspecialchars($device);
	$db = new PDO("mysql:host=localhost;dbname=analytics_data", "root", "");
	$data = $db -> query("SELECT * FROM reports WHERE device = '$device'; ");
	$reports = $data -> fetchAll(PDO::FETCH_ASSOC);
	$last_report = htmlspecialchars($reports[0]['report'] ?? "Нет данных.");
	$n_reports = 0;
	$positive_reports = 0;
	foreach ($reports as $report)
	{
		if ($report['positive'] == 1)
		{
			$positive_reports++;
		}
		$n_reports++;
	}

	try
	{
		$positive_percent = round($positive_reports / $n_reports * 100, 2)."%";		
	}

	catch(DivisionByZeroError $e)
	{
		$positive_percent = "Нет данных.";
	}

	echo "
	<tr>
		<td>$device</td>
		<td>$positive_percent</td>
		<td>$n_reports</td>
		<td>$last_report <a href='/problems.php?show_all=$device'>Больше проблем...</a></td>
	</tr> ";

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
		<h1>Актуальные проблемы информационных устройств, их аналитика</h1>
		<main>
			<table>
				<tr>
					<td id="table_h"><b>Устройство</b></td>
					<td id="table_h"><b>Положительные отзывы</b></td>
					<td id="table_h"><b>Количество</b></td>
					<td id="table_h"><b>Последняя проблема</b></td>
				</tr>
				<?php
				$devices = ["pc", "laptop", "mobile", "tablet", "watch", "universal", "tv"];

				foreach ($devices as $device)
				{
					build_row($device);
				}
				?>
			</table>
			<?php

			if ($show_all != "")
			{
				$db = new PDO("mysql:host=localhost;dbname=analytics_data", "root", "");				
				$reports2 = $db -> query("SELECT * FROM reports WHERE device = '$show_all'; ");
				$reports = $reports2 -> fetchAll(PDO::FETCH_ASSOC);
				if ($reports != null)
				{
					echo "<section'>
					<h2>Все проблемы по типу устройства: $show_all</h2><ol>";
					foreach ($reports as $report)
					{
						$rep = $report["report"];
						echo "<li>$rep</li>";
					}
					echo "</ol></section>";
				}
			}

			?>
		</main>
	</body>
</html>