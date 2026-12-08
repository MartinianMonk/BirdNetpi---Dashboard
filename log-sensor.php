<?php
// Cron logger: stores one sensor reading every ~5 min in sensor.db, with no browser open.
// crontab: */5 * * * * /usr/bin/php /home/<user>/bird-dashboard/log-sensor.php >/dev/null 2>&1
if (php_sapi_name() !== 'cli') { http_response_code(404); exit; }
require is_file(__DIR__ . '/config.php') ? __DIR__ . '/config.php' : __DIR__ . '/config.example.php';
if (!SENSOR_URL) { exit(0); }

$raw = shell_exec('curl -sf -m 6 --retry 1 ' . escapeshellarg(SENSOR_URL));
$j = $raw ? json_decode($raw, true) : null;
if (!is_array($j) || !isset($j['temp'])) { exit(1); }

$sdb = new SQLite3(__DIR__ . '/sensor.db');
$sdb->busyTimeout(3000);
$sdb->exec('CREATE TABLE IF NOT EXISTS readings (ts INTEGER, temp REAL, hum REAL, pm25 REAL)');
// Pressure column only appears once a BME280 starts sending it.
$hasP = false;
$cols = $sdb->query('PRAGMA table_info(readings)');
while ($c = $cols->fetchArray(SQLITE3_ASSOC)) { if ($c['name'] === 'pressure') { $hasP = true; } }
if (isset($j['pressure']) && !$hasP) { $sdb->exec('ALTER TABLE readings ADD COLUMN pressure REAL'); $hasP = true; }

$last = (int)$sdb->querySingle('SELECT MAX(ts) FROM readings');
if (time() - $last < 240) { exit(0); }   // the dashboard page already logged one

$st = $sdb->prepare('INSERT INTO readings (ts, temp, hum, pm25' . ($hasP ? ', pressure' : '') . ') VALUES (?,?,?,?' . ($hasP ? ',?' : '') . ')');
$st->bindValue(1, time()); $st->bindValue(2, (float)$j['temp']);
$st->bindValue(3, (float)($j['hum'] ?? 0)); $st->bindValue(4, (float)($j['pm25'] ?? 0));
if ($hasP) { $st->bindValue(5, isset($j['pressure']) ? (float)$j['pressure'] : null); }
$st->execute();
$sdb->exec('DELETE FROM readings WHERE ts < ' . (time() - 60 * 86400));
$sdb->close();
