<?php
$dictionary=array(
'UKRPOSHTA_TRACKING_ENDPOINT'=>'Адреса API',
'UKRPOSHTA_TRACKING_METHOD'=>'HTTP-метод',
'UKRPOSHTA_TRACKING_TOKEN'=>'Токен доступу',
'UKRPOSHTA_TRACKING_REGION'=>'Регіон / маршрут',
'UKRPOSHTA_TRACKING_TRACKING'=>'Номер відправлення',
'UKRPOSHTA_TRACKING_PAYLOAD'=>'Шаблон POST-запиту',
'UKRPOSHTA_TRACKING_HINT'=>'Локальний модуль. Дані не надсилаються, доки сценарій не викличе api().',
'UKRPOSHTA_TRACKING_LAST'=>'Останній результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}