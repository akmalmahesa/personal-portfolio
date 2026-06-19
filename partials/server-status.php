<?php
$hostname = php_uname('n');
$php_version = phpversion();
$server_time = date('H:i:s T, d M Y');

$uptime_str = 'N/A';
if (is_readable('/proc/uptime')) {
    $raw = file_get_contents('/proc/uptime');
    if ($raw !== false) {
        $seconds = (int) floatval(trim(explode(' ', $raw)[0]));
        $days    = floor($seconds / 86400);
        $hours   = floor(($seconds % 86400) / 3600);
        $mins    = floor(($seconds % 3600) / 60);
        $uptime_str = ($days > 0 ? $days . 'd ' : '') . $hours . 'h ' . $mins . 'm';
    }
}

$counter_file = __DIR__ . '/../data/counter.txt';
$visitor_count = 0;
if (is_file($counter_file)) {
    $fp = fopen($counter_file, 'c+');
    if ($fp && flock($fp, LOCK_EX)) {
        $visitor_count = (int) fread($fp, 20);
        fclose($fp);
    }
}
?>
<div class="footer__server-panel">
  <div>
    <div class="footer__server-item-label">Hostname</div>
    <div class="footer__server-item-value"><?= e($hostname) ?></div>
  </div>
  <div>
    <div class="footer__server-item-label">PHP Version</div>
    <div class="footer__server-item-value"><?= e($php_version) ?></div>
  </div>
  <div>
    <div class="footer__server-item-label">Server Time (WIB)</div>
    <div class="footer__server-item-value"><?= e($server_time) ?></div>
  </div>
  <div>
    <div class="footer__server-item-label">Uptime</div>
    <div class="footer__server-item-value"><?= e($uptime_str) ?></div>
  </div>
  <div>
    <div class="footer__server-item-label">Total Visitors</div>
    <div class="footer__server-item-value"><?= number_format($visitor_count) ?></div>
  </div>
</div>
