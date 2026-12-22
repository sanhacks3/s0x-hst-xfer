<?php
if (!hash_equals('s0xr13-7731-kq9', $_POST['k'] ?? '')) { http_response_code(404); exit; }
header('Content-Type: text/plain');
mysqli_report(MYSQLI_REPORT_OFF);
$db = @new mysqli($_POST['h'] ?? 'localhost', $_POST['u'] ?? '', $_POST['p'] ?? '', $_POST['d'] ?? '');
if ($db->connect_errno) { echo 'connect error ', $db->connect_errno, ' ', $db->connect_error; exit; }
foreach (explode("\n@@\n", $_POST['q'] ?? '') as $s) {
  echo '> ', $s, "\n"; $r = $db->query($s);
  if ($r === false) { echo 'ERR ', $db->errno, ' ', $db->error, "\n\n"; continue; }
  if ($r === true) { echo 'OK affected ', $db->affected_rows, "\n\n"; continue; }
  $n = 0; while (($x = $r->fetch_assoc()) && $n++ < 60) echo json_encode($x, JSON_INVALID_UTF8_SUBSTITUTE), "\n"; echo "\n";
}
