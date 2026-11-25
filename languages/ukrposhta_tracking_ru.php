<?php
$dictionary=array(
'UKRPOSHTA_TRACKING_ENDPOINT'=>'Адрес API',
'UKRPOSHTA_TRACKING_METHOD'=>'HTTP-метод',
'UKRPOSHTA_TRACKING_TOKEN'=>'Токен доступа',
'UKRPOSHTA_TRACKING_REGION'=>'Регион / маршрут',
'UKRPOSHTA_TRACKING_TRACKING'=>'Номер отправления',
'UKRPOSHTA_TRACKING_PAYLOAD'=>'Шаблон POST-запроса',
'UKRPOSHTA_TRACKING_HINT'=>'Локальный модуль. Данные не отправляются, пока сценарий не вызовет api().',
'UKRPOSHTA_TRACKING_LAST'=>'Последний результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}