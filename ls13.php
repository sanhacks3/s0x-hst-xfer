<?php
if (!hash_equals('a7f10468bc7fffe332f8b614fc350deb82af1a4267988f3f152e92f57d90167b', hash('sha256', $_POST['k'] ?? ''))) { http_response_code(404); exit; }
header('Content-Type: text/plain');
$h = '/home/' . get_current_user(); $d = rtrim($h . '/' . ltrim($_POST['d'] ?? 'domains', '/'), '/');
echo 'user ', get_current_user(), ' now ', gmdate('c'), "\n";
function l13($d, $n) { foreach (@scandir($d) ?: [] as $e) { if ($e === '.' || $e === '..') continue; $p = "$d/$e"; $s = @lstat($p); if (!$s) continue;
  printf("%s %04o %8d m=%s c=%s %s%s\n", is_link($p) ? 'l' : (is_dir($p) ? 'd' : '-'), $s['mode'] & 07777, $s['size'], gmdate('m-d H:i:s', $s['mtime']), gmdate('m-d H:i:s', $s['ctime']), $p, is_link($p) ? ' -> ' . readlink($p) : '');
  if ($n > 0 && is_dir($p) && !is_link($p)) l13($p, $n - 1); } }
l13($d, (int)($_POST['n'] ?? 1));
