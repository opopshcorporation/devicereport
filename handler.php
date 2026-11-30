<?php

$ip = $_SERVER['REMOTE_ADDR'];
$date = time();
$problem = $_POST["problem"];
$device = $_POST["device"];
$positive = $_POST["positive"] ?? 0;
if ($positive == "on") { $positive = 1; }
$db = new PDO("mysql:host=localhost;dbname=analytics_data", "root", "");

$query = $db -> prepare("INSERT INTO reports(ip, date, report, positive, device) VALUES (?, ?, ?, ?, ?)");
$query -> execute([$ip, $date, $problem, $positive, $device]);

header("Location: /");

?>