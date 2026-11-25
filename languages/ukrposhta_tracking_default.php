<?php
$dictionary=array(
'UKRPOSHTA_TRACKING_ENDPOINT'=>'API endpoint',
'UKRPOSHTA_TRACKING_METHOD'=>'HTTP method',
'UKRPOSHTA_TRACKING_TOKEN'=>'Access token',
'UKRPOSHTA_TRACKING_REGION'=>'Region / route',
'UKRPOSHTA_TRACKING_TRACKING'=>'Tracking number',
'UKRPOSHTA_TRACKING_PAYLOAD'=>'POST payload template',
'UKRPOSHTA_TRACKING_HINT'=>'Local-first module. No data leaves the system until api() is called.',
'UKRPOSHTA_TRACKING_LAST'=>'Last result'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}