# DeviceReport
Небольшой сайт, посвященный статистике и отзывах о разных устройствах. Сайт не публиковался на каком-либо домене, однако он обеспечен надежной защитой от XSS и SQL-инъекций. В PHP коде встроены htmlspecialchars() против XSS и подготовленные запросы против SQL-инъекций. На сайте нет кук, CSRF не возможен, от утечек все продумано. От флуда в репортах защищает конфиг в .htaccess
Люди могут смотреть статистику разных типов устройств и отправлять отзывы. Проект работает на MySQL. В проекте дополнительно есть файл .htaccess, который может пригодиться вам если вы захотите задеплоить сайт на своем сервере. В репозитории еще есть файл db.sql, который вы можете применить для настройки БД.<br><br>
<b>Не забудьте настроить в БД лимит запросов! Я делал проект только 1,5 дня, мог за чем-то не уследить.<b>
<hr>
<h2>Скриншоты</h2>
<h3>Главная</h3>
<img src="https://github.com/opopshcorporation/devicereport/blob/main/screenshots/home.png?raw=true">
<br>
<h3>Страница отправки отзыва</h3>
<img src="https://github.com/opopshcorporation/devicereport/blob/main/screenshots/report.png?raw=true">
<br>
<h3>Страница актуальных проблем</h3>
<img src="https://github.com/opopshcorporation/devicereport/blob/main/screenshots/problems.png?raw=true">
<br>
<h3>Страница актуальных проблем 2</h3>
<img src="https://github.com/opopshcorporation/devicereport/blob/main/screenshots/problems2.png?raw=true">
<br>
<h3>Страница 404</h3>
<img src="https://github.com/opopshcorporation/devicereport/blob/main/screenshots/404.png?raw=true">
