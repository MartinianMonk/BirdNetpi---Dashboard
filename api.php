<?php
header('Content-Type: application/json; charset=utf-8');

// DB_FILE, SENSOR_URL, LAT, LON come from config.php (your own, git-ignored) or config.example.php.
require is_file(__DIR__ . '/config.php') ? __DIR__ . '/config.php' : __DIR__ . '/config.example.php';
const UA ='BirdWeather/1.0 (personal BirdNET-Pi photo frame; low volume, cached)';
$cacheDir = __DIR__ . '/cache';
if (!is_dir($cacheDir)) { @mkdir($cacheDir, 0775); }

// True only for a request that came straight from a private/loopback address. A tunnel or proxy on this Pi connects from 127.0.0.1 but adds forwarding headers, so those count as "not home network".
function is_lan() {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'HTTP_FORWARDED', 'HTTP_TRUE_CLIENT_IP', 'HTTP_X_FORWARDED_HOST'] as $h) {
        if (!empty($_SERVER[$h])) { return false; }
    }
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    return $ip !== '' && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
}

function slug($s) { return preg_replace('/[^A-Za-z0-9_-]/', '_', $s); }

function local_tz($dir) {
    $f = $dir . '/tz.txt';
    if (is_file($f) && time() - filemtime($f) < 86400) {
        $t = trim(file_get_contents($f));
        if ($t !== '') { return $t; }
    }
    $t = trim((string)@shell_exec('timedatectl show --value --property=Timezone 2>/dev/null'));
    if ($t === '') { $t = 'Asia/Kolkata'; }
    @file_put_contents($f, $t);
    return $t;
}

function cached($dir, $key, $ttl, $fn) {
    $f = $dir . '/c_' . slug($key) . '.json';
    if (is_file($f) && time() - filemtime($f) < $ttl) {
        $v = json_decode(file_get_contents($f), true);
        if ($v !== null) { return $v; }
    }
    $v = $fn();
    @file_put_contents($f, json_encode($v));
    return $v;
}

function rows($db, $sql, $p = []) {
    $st = $db->prepare($sql);
    $i = 1;
    foreach ($p as $v) { $st->bindValue($i++, $v); }
    $r = $st->execute();
    $o = [];
    while ($x = $r->fetchArray(SQLITE3_ASSOC)) { $o[] = $x; }
    return $o;
}

function one($db, $sql, $p = []) {
    $r = rows($db, $sql, $p);
    if (!$r) { return null; }
    $v = array_values($r[0]);
    return $v[0];
}

// Indian seasons: Winter Dec-Feb, Spring Mar, Summer Apr-Jun, Monsoon Jul-Sep, Autumn Oct-Nov.
function season_info($ts) {
    $m = (int)date('n', $ts);
    $y = (int)date('Y', $ts);
    if ($m === 12)      { return ['Winter', "$y-12-01"]; }
    if ($m <= 2)        { return ['Winter', ($y - 1) . '-12-01']; }
    if ($m === 3)       { return ['Spring', "$y-03-01"]; }
    if ($m <= 6)        { return ['Summer', "$y-04-01"]; }
    if ($m <= 9)        { return ['Monsoon', "$y-07-01"]; }
    return ['Autumn', "$y-10-01"];
}

// Up to 20 clean sentences from a Wikipedia article: first 2 + an even spread of the rest.
function wiki_facts($title) {
    $url = 'https://en.wikipedia.org/w/api.php?action=query&prop=extracts&explaintext=1&exsectionformat=plain&redirects=1&format=json&titles='
         . rawurlencode($title);
    $raw = shell_exec('curl -sfL -m 15 -A ' . escapeshellarg(UA) . ' ' . escapeshellarg($url));
    $j = $raw ? json_decode($raw, true) : null;
    if (!$j || empty($j['query']['pages'])) { return []; }
    $page = reset($j['query']['pages']);
    $text = $page['extract'] ?? '';
    if ($text === '' || stripos($text, 'may refer to') !== false) { return []; }
    $text = preg_split('/\n(References|External links|See also|Further reading|Notes|Sources|Bibliography)\n/', $text)[0];
    $out = [];
    foreach (preg_split('/\n+/', $text) as $para) {
        $para = preg_replace(['/\s*\([^)]*\)/', '/\[\w+\]/'], '', $para);
        foreach (preg_split('/(?<=[.!?])\s+(?=[A-Z])/', trim($para)) as $s) {
            $s = trim($s);
            $n = mb_strlen($s);
            if ($n < 45 || $n > 230 || substr($s, -1) !== '.') { continue; }
            if (preg_match('/https?:|ISBN|doi:|\bet al\b/i', $s)) { continue; }
            $out[$s] = true;
        }
    }
    $out = array_keys($out);
    if (count($out) <= 20) { return $out; }
    $res = array_slice($out, 0, 2);
    $rest = array_slice($out, 2);
    $step = count($rest) / 18;
    for ($i = 0; $i < 18; $i++) { $res[] = $rest[(int)floor($i * $step)]; }
    return $res;
}

// Moon: age in days since new moon, lit fraction, name, emoji index 0-7.
function moon_info($ts) {
    $syn = 29.530588853;
    $age = fmod(($ts - 947182440) / 86400, $syn);
    if ($age < 0) { $age += $syn; }
    $names = ['New Moon', 'Waxing Crescent', 'First Quarter', 'Waxing Gibbous', 'Full Moon', 'Waning Gibbous', 'Last Quarter', 'Waning Crescent'];
    // New, quarters and full only within a day of the exact phase; crescents and gibbous fill the rest.
    $idx = 0;
    if ($age >= 1 && $age <= $syn - 1) { $idx = 1; foreach ([6.38, 8.38, 13.77, 15.77, 21.15, 23.15] as $k => $e) { if ($age >= $e) { $idx = $k + 2; } } }
    $dFull = 14.765 - $age; if ($dFull < 0) { $dFull += $syn; }
    return ['name' => $names[$idx], 'idx' => $idx, 'lit' => (int)round((1 - cos(2 * M_PI * $age / $syn)) / 2 * 100),
            'age' => round($age, 1), 'nextNew' => (int)($ts + ($syn - $age) * 86400), 'nextFull' => (int)($ts + $dFull * 86400)];
}

function sun_minutes($ts) {
    $s = date_sun_info($ts, LAT, LON);
    if (empty($s['sunrise']) || empty($s['sunset'])) { return [null, null, null, null]; }
    return [(int)date('G', $s['sunrise']) * 60 + (int)date('i', $s['sunrise']),
            (int)date('G', $s['sunset']) * 60 + (int)date('i', $s['sunset']), $s['sunrise'], $s['sunset']];
}

try {
    date_default_timezone_set(local_tz($cacheDir));
    $action = $_GET['action'] ?? 'weather';

    if ($action === 'img') {
        $file = $cacheDir . '/' . slug($_GET['sci_name'] ?? '') . '.jpg';
        if (!is_file($file)) { http_response_code(404); exit; }
        header('Content-Type: image/jpeg');
        header('Cache-Control: public, max-age=86400');
        readfile($file);
        exit;
    }

    if ($action === 'facts') {
        $sci = $_GET['sci_name'] ?? '';
        $com = $_GET['com_name'] ?? '';
        if ($sci === '') { throw new Exception('Missing scientific name'); }
        // Stored per bird; refreshed from Wikipedia when older than 30 days (old copy served if refresh fails).
        $f = $cacheDir . '/facts_' . slug($sci) . '.json';
        $miss = $cacheDir . '/factmiss_' . slug($sci);
        $have = is_file($f) ? json_decode(file_get_contents($f), true) : null;
        if ($have && time() - filemtime($f) < 30 * 86400) { echo json_encode($have); exit; }
        if (!$have && is_file($miss) && time() - filemtime($miss) < 3600) { echo json_encode(['status' => 'none']); exit; }
        $list = [];
        foreach ([$sci, $com] as $title) {
            if ($title !== '') { $list = wiki_facts($title); }
            if (count($list) >= 3) { break; }
        }
        if (count($list) >= 1) {
            $have = ['status' => 'success', 'facts' => $list];
            @file_put_contents($f, json_encode($have));
        } elseif ($have) {
            @touch($f);
        } else {
            @touch($miss);
            $have = ['status' => 'none'];
        }
        echo json_encode($have);
        exit;
    }

    if ($action === 'sensor') {
        $f = $cacheDir . '/sensor.json';
        if (is_file($f) && time() - filemtime($f) < 25) { echo file_get_contents($f); exit; }
        $raw = shell_exec('curl -sf -m 6 --retry 1 ' . escapeshellarg(SENSOR_URL));
        $j = $raw ? json_decode($raw, true) : null;
        if (!is_array($j) || !isset($j['temp'])) {
            if (is_file($f) && time() - filemtime($f) < 1800) { echo file_get_contents($f); exit; }
            echo json_encode(['status' => 'error']);
            exit;
        }
        $out = json_encode([
            'status' => 'success',
            'temp' => (float)$j['temp'],
            'hum' => (float)($j['hum'] ?? 0),
            'pm25' => (float)($j['pm25'] ?? 0),
            'pm10' => (float)($j['pm10'] ?? 0),
            'noise' => (float)($j['noise'] ?? 0),
        ]);
        @file_put_contents($f, $out);
        // Log a reading every 5 min into our own small DB (never birds.db) for the weather chart.
        $stamp = $cacheDir . '/sensor_logged';
        if (!is_file($stamp) || time() - filemtime($stamp) >= 300) {
            @touch($stamp);
            $sdb = new SQLite3(__DIR__ . '/sensor.db');
            $sdb->busyTimeout(3000);
            $sdb->exec('CREATE TABLE IF NOT EXISTS readings (ts INTEGER, temp REAL, hum REAL, pm25 REAL)');
            $st = $sdb->prepare('INSERT INTO readings (ts, temp, hum, pm25) VALUES (?,?,?,?)');
            $st->bindValue(1, time()); $st->bindValue(2, (float)$j['temp']);
            $st->bindValue(3, (float)($j['hum'] ?? 0)); $st->bindValue(4, (float)($j['pm25'] ?? 0));
            $st->execute();
            $sdb->exec('DELETE FROM readings WHERE ts < ' . (time() - 60 * 86400));
            $sdb->close();
        }
        echo $out;
        exit;
    }

    // Raspberry Pi health for the status window. Read-only: /proc, /sys, vcgencmd, ps, systemctl is-active (fixed commands, no user input).
    if ($action === 'pi') {
        if (!is_lan()) {   // visitors from outside: only the listening pill data, no hardware details
            $svc = [];
            foreach (['birdnet_recording' => 'Recording', 'birdnet_analysis' => 'Analysis'] as $u => $label) {
                $svc[] = ['name' => $label, 'ok' => trim((string)shell_exec('systemctl is-active ' . $u . ' 2>/dev/null')) === 'active'];
            }
            $newest = 0;
            foreach (glob(dirname(DB_FILE, 3) . '/BirdSongs/StreamData/*.wav') ?: [] as $w) { $newest = max($newest, (int)@filemtime($w)); }
            echo json_encode(['status' => 'success', 'lan' => false, 'services' => $svc, 'listenAge' => $newest ? max(0, time() - $newest) : null,
                              'temp' => null, 'throttled' => null, 'mem' => ['total' => 0, 'avail' => 0, 'swapTotal' => 0, 'swapFree' => 0]]);
            exit;
        }
        $o = ['status' => 'success', 'lan' => true];
        $t = @file_get_contents('/sys/class/thermal/thermal_zone0/temp');
        $o['temp'] = $t !== false ? round((int)$t / 1000, 1) : null;
        $mi = [];
        foreach (@file('/proc/meminfo', FILE_IGNORE_NEW_LINES) ?: [] as $l) {
            if (preg_match('/^(\w+):\s+(\d+)/', $l, $m)) { $mi[$m[1]] = (int)$m[2]; }
        }
        $o['mem'] = ['total' => (int)round(($mi['MemTotal'] ?? 0) / 1024), 'avail' => (int)round(($mi['MemAvailable'] ?? 0) / 1024),
                     'swapTotal' => (int)round(($mi['SwapTotal'] ?? 0) / 1024), 'swapFree' => (int)round(($mi['SwapFree'] ?? 0) / 1024)];
        $la = explode(' ', trim((string)@file_get_contents('/proc/loadavg')));
        $o['load'] = [(float)($la[0] ?? 0), (float)($la[1] ?? 0), (float)($la[2] ?? 0)];
        $o['cores'] = max(1, (int)preg_match_all('/^processor/m', (string)@file_get_contents('/proc/cpuinfo')));
        $up = explode(' ', trim((string)@file_get_contents('/proc/uptime')));
        $o['uptime'] = (int)($up[0] ?? 0);
        $o['disk'] = ['total' => round(disk_total_space('/') / 1073741824, 1), 'free' => round(disk_free_space('/') / 1073741824, 1)];
        $thr = shell_exec('vcgencmd get_throttled 2>/dev/null');
        $o['throttled'] = ($thr && preg_match('/0x([0-9a-fA-F]+)/', $thr, $m)) ? hexdec($m[1]) : null;
        $lite = isset($_GET['lite']);   // light poll for the header pill: skip the slower bits
        $clk = $lite ? null : shell_exec('vcgencmd measure_clock arm 2>/dev/null');
        $o['mhz'] = ($clk && preg_match('/=(\d+)/', $clk, $m)) ? (int)round($m[1] / 1000000) : null;
        // Seconds since BirdNET-Pi last wrote a recording chunk: proves the microphone is being listened to.
        $newest = 0;
        foreach (glob(dirname(DB_FILE, 3) . '/BirdSongs/StreamData/*.wav') ?: [] as $w) { $newest = max($newest, (int)@filemtime($w)); }
        $o['listenAge'] = $newest ? max(0, time() - $newest) : null;
        $o['wifi'] = null;
        foreach (@file('/proc/net/wireless', FILE_IGNORE_NEW_LINES) ?: [] as $l) {
            if (preg_match('/^\s*(\w+):\s+\d+\s+([\d.]+)\.?\s+(-?[\d.]+)\.?\s/', $l, $m)) { $o['wifi'] = ['quality' => (int)$m[2], 'dbm' => (int)$m[3]]; break; }
        }
        $top = [];
        foreach (explode("\n", $lite ? '' : trim((string)shell_exec('ps -eo rss=,args= --sort=-rss 2>/dev/null | head -6'))) as $l) {
            if (!preg_match('/^\s*(\d+)\s+(.*)$/', $l, $m)) { continue; }
            $name = preg_match('/([\w.-]+\.py)/', $m[2], $n) ? $n[1] : basename(strtok($m[2], ' '));
            $top[] = ['name' => $name, 'mb' => (int)round($m[1] / 1024)];
        }
        $o['top'] = $top;
        $svc = [];
        foreach (['birdnet_recording' => 'Recording', 'birdnet_analysis' => 'Analysis', 'chart_viewer' => 'Chart viewer', 'livestream' => 'Live stream', 'caddy' => 'Web server'] as $u => $label) {
            $svc[] = ['name' => $label, 'ok' => trim((string)shell_exec('systemctl is-active ' . $u . ' 2>/dev/null')) === 'active'];
        }
        $o['services'] = $svc;
        echo json_encode($o);
        exit;
    }

    // Restart the Pi. POST only, with a custom header so a web page on another site cannot trigger it.
    if ($action === 'reboot') {
        if (!is_lan()) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'home network only']);
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'bw') {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'POST with X-Requested-With: bw required']);
            exit;
        }
        shell_exec('(sleep 2; sudo -n /sbin/reboot) >/dev/null 2>&1 &');
        echo json_encode(['status' => 'success']);
        exit;
    }

    // eBird species page, using the species-code table that ships with BirdNET-Pi (read only; eBird blocks scripted lookups).
    if ($action === 'ebird') {
        $sci = $_GET['sci_name'] ?? '';
        $ebirds = [];
        $ef = dirname(DB_FILE) . '/ebird.php';
        if (is_file($ef)) { include $ef; }
        if (is_array($ebirds) && isset($ebirds[$sci]) && preg_match('/^[a-z0-9]+$/', $ebirds[$sci])) {
            echo json_encode(['status' => 'success', 'url' => 'https://ebird.org/species/' . $ebirds[$sci]]);
        } else {
            echo json_encode(['status' => 'none']);
        }
        exit;
    }

    $db = new SQLite3(DB_FILE, SQLITE3_OPEN_READONLY);
    $db->busyTimeout(3000);

    // Best (highest confidence) recent recording of a species, for the photo viewer's play button.
    if ($action === 'rec') {
        $sci = $_GET['sci_name'] ?? '';
        $r = rows($db, 'SELECT Date, Time, Com_Name, Confidence, File_Name FROM detections WHERE Sci_Name = ? AND Date >= ? ORDER BY Confidence DESC LIMIT 1',
                  [$sci, date('Y-m-d', time() - 30 * 86400)]);
        if (!$r) { $r = rows($db, 'SELECT Date, Time, Com_Name, Confidence, File_Name FROM detections WHERE Sci_Name = ? ORDER BY Confidence DESC LIMIT 1', [$sci]); }
        echo json_encode($r ? ['status' => 'success', 'rec' => $r[0]] : ['status' => 'none']);
        exit;
    }

    if ($action === 'image') {
        $sci = $_GET['sci_name'] ?? '';
        if ($sci === '') { throw new Exception('Missing scientific name'); }

        $response = file_get_contents('http://127.0.0.1/api/v1/image/' . rawurlencode($sci));
        if ($response === false) { throw new Exception('Could not retrieve bird image'); }

        $meta = json_decode($response, true);
        if ($meta && isset($meta['data']['image_url'])) {
            $file = $cacheDir . '/' . slug($sci) . '.jpg';
            if (!is_file($file)) {
                $u = preg_replace('/\?.*$/', '', $meta['data']['image_url']);
                if (preg_match('#/thumb/.+/\d+px-#', $u)) {
                    $small = preg_replace('#/\d+px-#', '/500px-', $u);
                } elseif (preg_match('#^(https://upload\.wikimedia\.org/wikipedia/commons)/(\w/\w\w/)([^/]+)$#', $u, $m)) {
                    $small = $m[1] . '/thumb/' . $m[2] . $m[3] . '/500px-' . $m[3];
                } else {
                    $small = $u;
                }
                $bytes = shell_exec('curl -sf -m 25 -A ' . escapeshellarg(UA) . ' ' . escapeshellarg($small));
                if ($bytes !== null && strlen($bytes) > 1000) { file_put_contents($file, $bytes); }
            }
            if (is_file($file)) {
                $meta['data']['image_url'] = 'api.php?action=img&sci_name=' . rawurlencode($sci);
                $response = json_encode($meta);
            }
        }
        echo $response;
        exit;
    }

    // Weather window, your own sensor: today's min/max/now, hourly averages, sun and moon. Reads sensor.db only.
    if ($action === 'wx') {
        echo json_encode(cached($cacheDir, 'wx', 60, function () {
            $now = time();
            $mid = strtotime('today', $now);
            $out = ['status' => 'success', 'now' => $now, 'hourly' => [], 'cur' => null, 'min' => null, 'max' => null, 'trend' => null, 'hasP' => false];
            foreach (['temp', 'hum', 'pm25', 'pressure'] as $k) { $out['hourly'][$k] = array_fill(0, 24, null); }
            if (is_file(__DIR__ . '/sensor.db')) {
                $sdb = new SQLite3(__DIR__ . '/sensor.db', SQLITE3_OPEN_READONLY);
                $sdb->busyTimeout(3000);
                $hasP = false;
                $cols = $sdb->query('PRAGMA table_info(readings)');
                while ($c = $cols->fetchArray(SQLITE3_ASSOC)) { if ($c['name'] === 'pressure') { $hasP = true; } }
                $out['hasP'] = $hasP;
                $pc = $hasP ? 'pressure' : 'NULL';
                $res = $sdb->query('SELECT ts, temp, hum, pm25, ' . $pc . ' p FROM readings WHERE ts >= ' . $mid . ' ORDER BY ts');
                $acc = [];
                $rowsT = [];
                while ($r = $res->fetchArray(SQLITE3_ASSOC)) {
                    $rowsT[] = $r;
                    $h = (int)date('G', (int)$r['ts']);
                    foreach (['temp' => 'temp', 'hum' => 'hum', 'pm25' => 'pm25', 'pressure' => 'p'] as $k => $col) {
                        if ($r[$col] !== null) { $acc[$k][$h][] = (float)$r[$col]; }
                    }
                }
                $sdb->close();
                foreach ($acc as $k => $hs) { foreach ($hs as $h => $v) { $out['hourly'][$k][$h] = round(array_sum($v) / count($v), $k === 'pressure' ? 1 : ($k === 'temp' ? 1 : 0)); } }
                if ($rowsT) {
                    $last = $rowsT[count($rowsT) - 1];
                    $out['cur'] = ['ts' => (int)$last['ts'], 'temp' => (float)$last['temp'], 'hum' => (float)$last['hum'], 'pm25' => (float)$last['pm25'], 'pressure' => $last['p'] === null ? null : (float)$last['p']];
                    $t = array_map(function ($r) { return (float)$r['temp']; }, $rowsT);
                    $out['min'] = min($t); $out['max'] = max($t);
                    foreach ($rowsT as $r) { if ((int)$r['ts'] >= (int)$last['ts'] - 3600 - 150) { $out['trend'] = round((float)$last['temp'] - (float)$r['temp'], 1); break; } }
                }
            }
            $fmt = function ($t) { return $t ? date('H:i', $t) : null; };
            $s = date_sun_info($now, LAT, LON);
            $y = date_sun_info($now - 86400, LAT, LON);
            $len = (!empty($s['sunrise']) && !empty($s['sunset'])) ? (int)round(($s['sunset'] - $s['sunrise']) / 60) : null;
            $ylen = (!empty($y['sunrise']) && !empty($y['sunset'])) ? (int)round(($y['sunset'] - $y['sunrise']) / 60) : null;
            $out['sun'] = ['rise' => $fmt($s['sunrise'] ?? 0), 'set' => $fmt($s['sunset'] ?? 0), 'dawn' => $fmt($s['civil_twilight_begin'] ?? 0), 'dusk' => $fmt($s['civil_twilight_end'] ?? 0),
                           'noon' => $fmt($s['transit'] ?? 0), 'len' => $len, 'delta' => ($len !== null && $ylen !== null) ? $len - $ylen : null];
            $m = moon_info($now);
            $m['nextNewTxt'] = date('D j M', $m['nextNew']);
            $m['nextFullTxt'] = date('D j M', $m['nextFull']);
            $out['moon'] = $m;
            return $out;
        }));
        exit;
    }

    // Internet forecast (Open-Meteo, no key). Only called when the weather window opens. Coordinates rounded to ~1 km. Cached 30 min.
    if ($action === 'forecast') {
        $f = $cacheDir . '/forecast.json';
        if (is_file($f) && time() - filemtime($f) < 1800) { echo file_get_contents($f); exit; }
        $miss = $cacheDir . '/forecast.miss';
        if (is_file($miss) && time() - filemtime($miss) < 300) { echo json_encode(['status' => 'none']); exit; }
        $url = 'https://api.open-meteo.com/v1/forecast?latitude=' . round(LAT, 2) . '&longitude=' . round(LON, 2) .
            '&current=temperature_2m,apparent_temperature,relative_humidity_2m,cloud_cover,pressure_msl,wind_speed_10m,wind_direction_10m,precipitation' .
            '&daily=temperature_2m_max,temperature_2m_min,precipitation_probability_max,uv_index_max,weather_code&forecast_days=3&timezone=auto';
        $raw = shell_exec('curl -sf -m 8 ' . escapeshellarg($url));
        $j = $raw ? json_decode($raw, true) : null;
        if (!is_array($j) || !isset($j['current'], $j['daily'])) { @touch($miss); echo json_encode(['status' => 'none']); exit; }
        $out = json_encode(['status' => 'success', 'current' => $j['current'], 'daily' => $j['daily']]);
        @file_put_contents($f, $out);
        echo $out;
        exit;
    }

    // Tonight so far: detections since the latest sunset (or last night's, in daytime) plus 24-hour clocks per species over 90 days.
    if ($action === 'tonight') {
        echo json_encode(cached($cacheDir, 'tonight', 20, function () use ($db) {
            $now = time();
            $s0 = date_sun_info($now, LAT, LON);
            $s1 = date_sun_info($now - 86400, LAT, LON);
            if (empty($s0['sunrise']) || empty($s0['sunset']) || empty($s1['sunset'])) { return ['status' => 'none']; }
            if ($now >= $s0['sunset']) { $a = $s0['sunset']; $b = $now; $live = true; }
            elseif ($now < $s0['sunrise']) { $a = $s1['sunset']; $b = $now; $live = true; }
            else { $a = $s1['sunset']; $b = $s0['sunrise']; $live = false; }   // daytime: show last night
            $A = date('Y-m-d H:i:s', $a); $B = date('Y-m-d H:i:s', $b);
            $sp = [];
            $total = 0;
            foreach (rows($db, "SELECT Com_Name n, Sci_Name s, COUNT(*) c, MAX(Date || ' ' || Time) l, MAX(Confidence) m FROM detections WHERE (Date || ' ' || Time) >= ? AND (Date || ' ' || Time) <= ? GROUP BY Com_Name ORDER BY c DESC", [$A, $B]) as $r) {
                $sp[] = ['name' => $r['n'], 'sci' => $r['s'], 'c' => (int)$r['c'], 'last' => substr($r['l'], 11, 5), 'conf' => (float)$r['m']];
                $total += (int)$r['c'];
            }
            // Night callers of the last 90 days (21:00-04:30) come first as clock choices, then tonight's species.
            $since = date('Y-m-d', $now - 90 * 86400);
            $names = [];
            foreach (rows($db, "SELECT Com_Name n FROM detections WHERE Date >= ? AND (Time >= '21:00:00' OR Time < '04:30:00') GROUP BY Com_Name ORDER BY COUNT(*) DESC LIMIT 8", [$since]) as $r) { $names[] = $r['n']; }
            $night = $names;
            foreach ($sp as $r) { if (!in_array($r['name'], $names, true) && count($names) < 30) { $names[] = $r['name']; } }
            $clock = [];
            if ($names) {
                $ph = implode(',', array_fill(0, count($names), '?'));
                foreach (rows($db, "SELECT Com_Name n, CAST(substr(Time,1,2) AS INTEGER) h, COUNT(*) c FROM detections WHERE Date >= ? AND Com_Name IN ($ph) GROUP BY n, h", array_merge([$since], $names)) as $r) {
                    if (!isset($clock[$r['n']])) { $clock[$r['n']] = array_fill(0, 24, 0); }
                    $clock[$r['n']][(int)$r['h']] = (int)$r['c'];
                }
            }
            return ['status' => 'success', 'live' => $live, 'since' => date('H:i', $a), 'until' => date('H:i', $b), 'total' => $total, 'species' => $sp, 'night' => $night, 'chips' => $names, 'clock' => $clock,
                    'rise' => date('H:i', $s0['sunrise']), 'set' => date('H:i', $s0['sunset'])];
        }));
        exit;
    }

    // Hour-of-day detection counts (last 90 days) for one species, for the ring clock in the bird viewer. sci_name is only ever a bound parameter.
    if ($action === 'clock') {
        $c = array_fill(0, 24, 0);
        $since = date('Y-m-d', time() - 90 * 86400);
        foreach (rows($db, 'SELECT CAST(substr(Time,1,2) AS INTEGER) h, COUNT(*) c FROM detections WHERE Sci_Name = ? AND Date >= ? GROUP BY h', [(string)($_GET['sci_name'] ?? ''), $since]) as $r) {
            if ($r['h'] >= 0 && $r['h'] < 24) { $c[(int)$r['h']] = (int)$r['c']; }
        }
        echo json_encode(['status' => 'success', 'clock' => $c]);
        exit;
    }

    // Bird picker list for the data box window: top species by detections.
    if ($action === 'species') {
        $l = cached($cacheDir, 'species_list', 600, function () use ($db) {
            $o = [];
            foreach (rows($db, 'SELECT Sci_Name s, Com_Name n, COUNT(*) c FROM detections GROUP BY Sci_Name ORDER BY c DESC LIMIT 120') as $r) { $o[] = ['sci' => $r['s'], 'name' => $r['n'], 'c' => (int)$r['c']]; }
            return $o;
        });
        echo json_encode(['status' => 'success', 'list' => $l]);
        $db->close();
        exit;
    }

    // Data box window: one metric over a date range plus the previous period of the same length. sci is only ever a bound parameter.
    if ($action === 'detail') {
        $m = (string)($_GET['m'] ?? '');
        if (!in_array($m, ['hour', 'day', 'weekday', 'month', 'spday', 'conf', 'heat', 'typical', 'disc', 'top', 'dark', 'ncal', 'sens', 'tband', 'rare', 'reg', 'aband', 'hband', 'aday', 'acmp', 'aspecies', 'life', 'moon', 'rel', 'seen'], true)) {
            echo json_encode(['status' => 'error', 'message' => 'unknown metric']);
            exit;
        }
        $nn = ['today' => 1, '7' => 7, '30' => 30, '90' => 90, 'all' => 0];
        $rr = (string)($_GET['r'] ?? '30');
        if (!isset($nn[$rr])) { $rr = '30'; }
        $sci = (string)($_GET['sci'] ?? '');
        $out = cached($cacheDir, 'dt_' . md5($m . '|' . $rr . '|' . $sci . '|' . date('Y-m-d')), 60, function () use ($db, $m, $rr, $nn, $sci) {
            $now = time();
            $n = $nn[$rr];
            $to = date('Y-m-d', $now);
            $first = (string)one($db, 'SELECT MIN(Date) FROM detections');
            $from = $n ? date('Y-m-d', $now - ($n - 1) * 86400) : ($first !== '' ? $first : $to);
            $span = (int)round((strtotime($to) - strtotime($from)) / 86400) + 1;
            $wh = ' WHERE Date >= ? AND Date <= ?' . ($sci !== '' ? ' AND Sci_Name = ?' : '');
            $bind = function ($a, $b) use ($sci) { $p = [$a, $b]; if ($sci !== '') { $p[] = $sci; } return $p; };
            $sp = ($m === 'spday' || $m === 'month' || $m === 'disc');
            $tot = function ($a, $b) use ($db, $wh, $bind, $sp) {
                return (int)one($db, 'SELECT COUNT(' . ($sp ? 'DISTINCT Sci_Name' : '*') . ') FROM detections' . $wh, $bind($a, $b));
            };
            $ser = function ($a, $b) use ($db, $m, $wh, $bind, $span) {
                $p = $bind($a, $b);
                if ($m === 'hour') {
                    $v = array_fill(0, 24, 0);
                    foreach (rows($db, 'SELECT CAST(substr(Time,1,2) AS INTEGER) h, COUNT(*) c FROM detections' . $wh . ' GROUP BY h', $p) as $r) {
                        if ($r['h'] >= 0 && $r['h'] < 24) { $v[(int)$r['h']] = (int)$r['c']; }
                    }
                    return ['v' => $v];
                }
                if ($m === 'day' || $m === 'spday' || $m === 'month') {
                    $mon = $span > 92 || $m === 'month';   // long spans are grouped by month
                    $g = $mon ? 'substr(Date,1,7)' : 'Date';
                    $agg = $m === 'day' ? 'COUNT(*)' : 'COUNT(DISTINCT Sci_Name)';
                    $map = [];
                    foreach (rows($db, "SELECT $g k, $agg c FROM detections" . $wh . ' GROUP BY k', $p) as $r) { $map[$r['k']] = (int)$r['c']; }
                    $keys = [];
                    if ($mon) {
                        $t = strtotime(substr($a, 0, 7) . '-01');
                        while (date('Y-m', $t) <= substr($b, 0, 7)) { $keys[] = date('Y-m', $t); $t = strtotime('+1 month', $t); }
                    } else {
                        $t = strtotime($a);
                        while ($t <= strtotime($b)) { $keys[] = date('Y-m-d', $t); $t = strtotime('+1 day', $t); }
                    }
                    $v = [];
                    foreach ($keys as $k) { $v[] = $map[$k] ?? 0; }
                    return ['v' => $v, 'labels' => $keys];
                }
                if ($m === 'weekday') {
                    $v = array_fill(0, 7, 0);
                    foreach (rows($db, "SELECT CAST(strftime('%w', Date) AS INTEGER) w, COUNT(*) c, COUNT(DISTINCT Date) d FROM detections" . $wh . ' GROUP BY w', $p) as $r) {
                        $v[((int)$r['w'] + 6) % 7] = $r['d'] > 0 ? (int)round($r['c'] / $r['d']) : 0;
                    }
                    return ['v' => $v];
                }
                if ($m === 'conf') {
                    $v = array_fill(0, 7, 0);
                    foreach (rows($db, 'SELECT CAST((Confidence - 0.65) * 20 AS INTEGER) b, COUNT(*) c FROM detections' . $wh . ' AND Confidence >= 0.65 GROUP BY b', $p) as $r) {
                        $v[min(6, max(0, (int)$r['b']))] += (int)$r['c'];
                    }
                    return ['v' => $v];
                }
                if ($m === 'heat') {
                    $grid = [];
                    for ($w = 0; $w < 7; $w++) { $grid[] = array_fill(0, 24, 0); }
                    foreach (rows($db, "SELECT CAST(strftime('%w', Date) AS INTEGER) w, CAST(substr(Time,1,2) AS INTEGER) h, COUNT(*) c FROM detections" . $wh . ' GROUP BY w, h', $p) as $r) {
                        if ($r['h'] >= 0 && $r['h'] < 24) { $grid[((int)$r['w'] + 6) % 7][(int)$r['h']] = (int)$r['c']; }
                    }
                    return ['v' => [], 'grid' => $grid];
                }
                if ($m === 'typical') {   // average per hour over the range, today left out
                    $v = array_fill(0, 24, 0);
                    $e = date('Y-m-d', strtotime($b . ' -1 day'));
                    if ($a <= $e) {
                        foreach (rows($db, 'SELECT CAST(substr(Time,1,2) AS INTEGER) h, COUNT(*) c FROM detections' . $wh . ' GROUP BY h', $bind($a, $e)) as $r) {
                            if ($r['h'] >= 0 && $r['h'] < 24) { $v[(int)$r['h']] = (int)$r['c']; }
                        }
                        $days = max(1, (int)one($db, 'SELECT COUNT(DISTINCT Date) FROM detections' . $wh, $bind($a, $e)));
                        foreach ($v as $h => $c) { $v[$h] = round($c / $days, 1); }
                    }
                    return ['v' => $v];
                }
                // disc: species discovered so far, by month, all time
                $v = [];
                $keys = [];
                $cum = 0;
                foreach (rows($db, 'SELECT substr(f,1,7) m, COUNT(*) c FROM (SELECT Sci_Name, MIN(Date) f FROM detections GROUP BY Sci_Name) GROUP BY m ORDER BY m') as $r) {
                    $cum += (int)$r['c'];
                    $keys[] = $r['m'];
                    $v[] = $cum;
                }
                return ['v' => $v, 'labels' => $keys];
            };
            $base = ['m' => $m, 'r' => $rr, 'from' => $from, 'to' => $to];
            $nd = "CASE WHEN Time < '04:30:00' THEN date(Date, '-1 day') ELSE Date END";
            $night = " WHERE (Time >= '21:00:00' OR Time < '04:30:00') AND Date >= ? AND Date <= ?";
            if ($m === 'top') {
                $l = [];
                foreach (rows($db, 'SELECT Com_Name n, COUNT(*) c FROM detections' . $wh . ' GROUP BY Sci_Name ORDER BY c DESC LIMIT 10', $bind($from, $to)) as $r) { $l[] = ['name' => $r['n'], 'c' => (int)$r['c']]; }
                return $base + ['list' => $l, 'total' => $tot($from, $to)];
            }
            if ($m === 'seen') {   // season tracker: every species, last day heard and days heard (all time)
                $l = [];
                foreach (rows($db, 'SELECT Com_Name n, Sci_Name s, MIN(Date) f, MAX(Date) l, COUNT(DISTINCT Date) dd, COUNT(*) c FROM detections GROUP BY Sci_Name ORDER BY l ASC, c DESC LIMIT 400', []) as $r) {
                    $l[] = ['name' => $r['n'], 'sci' => $r['s'], 'f' => $r['f'], 'l' => $r['l'], 'dd' => (int)$r['dd'], 'c' => (int)$r['c'], 'ago' => (int)round((strtotime($to) - strtotime($r['l'])) / 86400)];
                }
                return $base + ['list' => $l];
            }
            if ($m === 'moon') {   // night detections (21:00-04:30) per night, grouped by moon phase
                $cn = [];
                foreach (rows($db, "SELECT $nd nd, COUNT(*) c FROM detections$night GROUP BY nd", [$from, $to]) as $r) { $cn[$r['nd']] = (int)$r['c']; }
                $grp = [0, 1, 2, 3, 4, 3, 2, 1];
                $nm = ['New moon', 'Crescent', 'Quarter', 'Gibbous', 'Full moon'];
                $bd = [];
                for ($k = 0; $k < 5; $k++) { $bd[$k] = ['k' => $k, 'name' => $nm[$k], 'nights' => 0, 'total' => 0, 'avg' => null]; }
                $today = date('Y-m-d', $now);
                foreach ($cn as $d => $c) {
                    if ($d < $from || $d >= $today || $c <= 0) { continue; }   // tonight is unfinished; a night with no calls is probably a recorder gap
                    $k = $grp[moon_info(strtotime($d . ' 22:00:00'))['idx']];
                    $bd[$k]['nights']++;
                    $bd[$k]['total'] += $c;
                }
                $nt = 0;
                foreach ($bd as $k => $b) { $nt += $b['nights']; if ($b['nights']) { $bd[$k]['avg'] = round($b['total'] / $b['nights'], 1); } }
                return $base + ['bands' => $bd, 'nights' => $nt, 'ndays' => $nt];
            }
            if ($m === 'rel') {   // detections in 30-minute bins from 2 h before to 12 h after that day's sunrise
                $relf = function ($a, $b) use ($db) {
                    $v = array_fill(0, 28, 0);
                    $rise = [];
                    $ds = [];
                    foreach (rows($db, 'SELECT Date d, (CAST(substr(Time,1,2) AS INTEGER) * 60 + CAST(substr(Time,4,2) AS INTEGER)) / 5 t, COUNT(*) c FROM detections WHERE Date >= ? AND Date <= ? GROUP BY d, t', [$a, $b]) as $r) {
                        $d = $r['d'];
                        if (!array_key_exists($d, $rise)) { $rise[$d] = sun_minutes(strtotime($d . ' 12:00:00'))[0]; }
                        if ($rise[$d] === null) { continue; }
                        $k = (int)floor(($r['t'] * 5 + 2 - $rise[$d] + 120) / 30);
                        if ($k < 0 || $k > 27) { continue; }
                        $v[$k] += (int)$r['c'];
                        $ds[$d] = 1;
                    }
                    return [$v, count($ds)];
                };
                $cu = $relf($from, $to);
                $res = $base + ['v' => $cu[0], 'ndays' => $cu[1], 'total' => array_sum($cu[0])];
                if ($n) {
                    $pf = date('Y-m-d', $now - (2 * $n - 1) * 86400);
                    $pt = date('Y-m-d', $now - $n * 86400);
                    $pv = $relf($pf, $pt);
                    $res += ['prev' => $pv[0], 'pfrom' => $pf, 'pto' => $pt, 'prevTotal' => array_sum($pv[0])];
                }
                return $res;
            }
            if ($m === 'life') {   // every bird heard in the range, with its all-time first and last day
                $l = [];
                foreach (rows($db, 'SELECT d.Com_Name n, d.Sci_Name s, COUNT(*) c, t.f f, t.l l, t.tot tot FROM detections d JOIN (SELECT Sci_Name s, MIN(Date) f, MAX(Date) l, COUNT(*) tot FROM detections GROUP BY Sci_Name) t ON t.s = d.Sci_Name WHERE d.Date >= ? AND d.Date <= ? GROUP BY d.Sci_Name ORDER BY c DESC LIMIT 400', [$from, $to]) as $r) {
                    $l[] = ['name' => $r['n'], 'sci' => $r['s'], 'c' => (int)$r['c'], 'tot' => (int)$r['tot'], 'f' => $r['f'], 'l' => $r['l']];
                }
                return $base + ['list' => $l, 'all' => (int)one($db, 'SELECT COUNT(DISTINCT Sci_Name) FROM detections')];
            }
            if ($m === 'rare') {   // species heard in the range, fewest detections ever first
                $l = [];
                foreach (rows($db, 'SELECT d.Com_Name n, COUNT(*) c, t.tot tot FROM detections d JOIN (SELECT Sci_Name s, COUNT(*) tot FROM detections GROUP BY Sci_Name) t ON t.s = d.Sci_Name WHERE d.Date >= ? AND d.Date <= ? GROUP BY d.Sci_Name ORDER BY t.tot ASC, c DESC LIMIT 10', [$from, $to]) as $r) {
                    $l[] = ['name' => $r['n'], 'c' => (int)$r['c'], 'tot' => (int)$r['tot']];
                }
                return $base + ['list' => $l];
            }
            if ($m === 'reg') {   // species heard on the most days of the range
                $l = [];
                foreach (rows($db, 'SELECT Com_Name n, COUNT(DISTINCT Date) dd, COUNT(*) c FROM detections' . $wh . ' GROUP BY Sci_Name ORDER BY dd DESC, c DESC LIMIT 12', $bind($from, $to)) as $r) {
                    $l[] = ['name' => $r['n'], 'dd' => (int)$r['dd'], 'c' => (int)$r['c']];
                }
                return $base + ['list' => $l, 'span' => $span];
            }
            if ($m === 'dark') {
                $l = [];
                foreach (rows($db, "SELECT Com_Name n, COUNT(*) c, COUNT(DISTINCT $nd) k FROM detections$night GROUP BY Sci_Name ORDER BY c DESC LIMIT 10", [$from, $to]) as $r) {
                    $l[] = ['name' => $r['n'], 'c' => (int)$r['c'], 'nights' => (int)$r['k']];
                }
                return $base + ['list' => $l, 'total' => (int)one($db, "SELECT COUNT(*) FROM detections$night", [$from, $to]), 'nights' => (int)one($db, "SELECT COUNT(DISTINCT $nd) FROM detections$night", [$from, $to])];
            }
            if ($m === 'ncal') {
                $days = [];
                for ($t = strtotime($from); $t <= strtotime($to); $t = strtotime('+1 day', $t)) { $days[date('Y-m-d', $t)] = count($days); }
                $g = [];
                foreach (rows($db, "SELECT Com_Name n, $nd nd, COUNT(*) c FROM detections$night GROUP BY Sci_Name, nd", [$from, $to]) as $r) {
                    if (!isset($days[$r['nd']])) { continue; }
                    if (!isset($g[$r['n']])) { $g[$r['n']] = ['name' => $r['n'], 'v' => array_fill(0, count($days), 0), 'sum' => 0]; }
                    $g[$r['n']]['v'][$days[$r['nd']]] = (int)$r['c'];
                    $g[$r['n']]['sum'] += (int)$r['c'];
                }
                usort($g, function ($a, $b) { return $b['sum'] - $a['sum']; });
                return $base + ['grid' => array_slice($g, 0, 5), 'days' => array_keys($days)];
            }
            if ($m === 'aband' || $m === 'hband' || $m === 'aday' || $m === 'acmp' || $m === 'aspecies') {   // birds against the air sensor, hour by hour
                $sf = __DIR__ . '/sensor.db';
                $none = $base + ['bands' => [], 'days' => [], 'hours' => 0, 'ndays' => 0, 'clean' => null, 'smoky' => null, 'list' => []];
                if (!is_file($sf)) { return $none; }
                $sdb = new SQLite3($sf, SQLITE3_OPEN_READONLY);
                $smin = (int)$sdb->querySingle('SELECT MIN(ts) FROM readings');
                if ($rr === 'all' && $smin) { $from = date('Y-m-d', $smin); $base['from'] = $from; $none['from'] = $from; }
                $t0 = strtotime($from);
                $sh = [];
                $q = $sdb->query("SELECT strftime('%Y-%m-%d', ts, 'unixepoch', 'localtime') d, strftime('%H', ts, 'unixepoch', 'localtime') h, AVG(hum) u, AVG(pm25) p FROM readings WHERE ts >= $t0 GROUP BY d, h");
                while ($r = $q->fetchArray(SQLITE3_ASSOC)) { $sh[] = $r; }
                $sdb->close();
                $cnt = [];
                $dc = [];
                foreach (rows($db, 'SELECT Date d, substr(Time,1,2) h, COUNT(*) c FROM detections WHERE Date >= ? AND Date <= ? GROUP BY Date, h', [$from, $to]) as $r) {
                    $cnt[$r['d'] . $r['h']] = (int)$r['c'];
                    $dc[$r['d']] = ($dc[$r['d']] ?? 0) + (int)$r['c'];
                }
                // Birds sing by the clock, so each hour is judged against the usual count for that clock hour (100 = usual).
                $hs = array_fill(0, 24, 0);
                $hn = array_fill(0, 24, 0);
                foreach ($sh as $r) { $hs[(int)$r['h']] += $cnt[$r['d'] . $r['h']] ?? 0; $hn[(int)$r['h']]++; }
                if ($m === 'aspecies') {   // each bird: activity in poor air (PM2.5 above 90) against cleaner air, hour of day by hour of day
                    $hp = array_fill(0, 24, 0);
                    $hc = 0;
                    $hq = 0;
                    $dset = [];
                    foreach ($sh as $r) {
                        if ($r['p'] === null) { continue; }
                        $hp[(int)$r['h']]++;
                        $dset[$r['d']] = 1;
                        if ($r['p'] > 90) { $hq++; } else { $hc++; }
                    }
                    $sp = [];
                    $nmv = [];
                    foreach (rows($db, 'SELECT Date d, substr(Time,1,2) h, Sci_Name s, Com_Name n, COUNT(*) c FROM detections WHERE Date >= ? AND Date <= ? AND Sci_Name IN (SELECT Sci_Name FROM detections WHERE Date >= ? AND Date <= ? GROUP BY Sci_Name ORDER BY COUNT(*) DESC LIMIT 15) GROUP BY Date, h, Sci_Name', [$from, $to, $from, $to]) as $r) {
                        $sp[$r['s']][$r['d'] . $r['h']] = (int)$r['c'];
                        $nmv[$r['s']] = $r['n'];
                    }
                    $l = [];
                    foreach ($sp as $sn => $cs) {
                        $hsum = array_fill(0, 24, 0);
                        foreach ($sh as $r) { if ($r['p'] !== null) { $hsum[(int)$r['h']] += $cs[$r['d'] . $r['h']] ?? 0; } }
                        $ix = [0, 0];
                        $nx = [0, 0];
                        $tot = 0;
                        foreach ($sh as $r) {
                            if ($r['p'] === null) { continue; }
                            $h = (int)$r['h'];
                            $c = $cs[$r['d'] . $r['h']] ?? 0;
                            $tot += $c;
                            $typ = $hp[$h] ? $hsum[$h] / $hp[$h] : 0;
                            if ($typ <= 0) { continue; }
                            $g = $r['p'] > 90 ? 1 : 0;
                            $ix[$g] += $c / $typ * 100;
                            $nx[$g]++;
                        }
                        if ($nx[0] >= 3 && $nx[1] >= 3 && $tot >= 10 && $ix[0] > 0 && $ix[0] / $nx[0] >= 20) {   // a near-zero baseline would give silly percentages
                            $ic = $ix[0] / $nx[0];
                            $ip = $ix[1] / $nx[1];
                            $l[] = ['name' => $nmv[$sn], 'c' => $tot, 'ic' => (int)round($ic), 'ip' => (int)round($ip), 'ch' => (int)round(($ip / $ic - 1) * 100), 'nh' => min($nx[0], $nx[1])];
                        }
                    }
                    usort($l, function ($a, $b) { return $b['ch'] <=> $a['ch']; });
                    $res = $none;
                    $res['list'] = $l;
                    $res['hours'] = $hc + $hq;
                    $res['hc'] = $hc;
                    $res['hq'] = $hq;
                    $res['ndays'] = count($dset);
                    return $res;
                }
                $air = ($m !== 'hband');
                $acc = [];
                $dd = [];
                $hours = 0;
                foreach ($sh as $r) {
                    $c = $cnt[$r['d'] . $r['h']] ?? 0;
                    $typ = $hn[(int)$r['h']] ? $hs[(int)$r['h']] / $hn[(int)$r['h']] : 0;
                    if ($r['p'] !== null) { $dd[$r['d']]['ps'] = ($dd[$r['d']]['ps'] ?? 0) + $r['p']; $dd[$r['d']]['h'] = ($dd[$r['d']]['h'] ?? 0) + 1; }
                    $v = $air ? $r['p'] : $r['u'];
                    if ($v === null) { continue; }
                    $hours++;
                    if ($air) { $k = 5; foreach ([30, 60, 90, 120, 250] as $i => $lim) { if ($v <= $lim) { $k = $i; break; } } }
                    else { $k = (int)(floor(min($v, 99.9) / 10) * 10); }
                    $acc[$k]['n'] = ($acc[$k]['n'] ?? 0) + 1;
                    $acc[$k]['s'] = ($acc[$k]['s'] ?? 0) + $c;
                    if ($typ > 0) { $acc[$k]['i'] = ($acc[$k]['i'] ?? 0) + $c / $typ * 100; $acc[$k]['ni'] = ($acc[$k]['ni'] ?? 0) + 1; }
                }
                $res = $none;
                $res['hours'] = $hours;
                $res['ndays'] = count($dd);
                if ($m === 'aband' || $m === 'hband') {
                    $nm = ['Good', 'Satisfactory', 'Moderate', 'Poor', 'Very poor', 'Severe'];
                    $keys = $air ? [0, 1, 2, 3, 4, 5] : array_keys($acc);
                    sort($keys);
                    foreach ($keys as $k) {
                        $a = $acc[$k] ?? null;
                        $res['bands'][] = ['k' => $k, 'name' => $air ? $nm[$k] : $k . '–' . ($k + 10) . '%', 'n' => $a ? $a['n'] : 0,
                            'avg' => $a ? round($a['s'] / $a['n'], 1) : null, 'idx' => ($a && !empty($a['ni'])) ? (int)round($a['i'] / $a['ni']) : null];
                    }
                    return $res;
                }
                $days = [];
                for ($t = $t0; $t <= strtotime($to); $t = strtotime('+1 day', $t)) {
                    $d = date('Y-m-d', $t);
                    $days[] = ['d' => $d, 'p' => isset($dd[$d]) ? (int)round($dd[$d]['ps'] / $dd[$d]['h']) : null, 'c' => $dc[$d] ?? 0, 'h' => $dd[$d]['h'] ?? 0];
                }
                if ($m === 'aday') { $res['days'] = $days; return $res; }
                // acmp: the cleanest and the smokiest day that has at least 6 hours of readings
                $ok = [];
                foreach ($days as $x) { if ($x['p'] !== null && $x['h'] >= 6) { $ok[] = $x; } }
                if (count($ok) >= 2) {
                    usort($ok, function ($a, $b) { return $a['p'] <=> $b['p']; });
                    $pick = function ($x) use ($cnt) {
                        $v = [];
                        for ($h = 0; $h < 24; $h++) { $v[] = $cnt[$x['d'] . sprintf('%02d', $h)] ?? 0; }
                        return ['d' => $x['d'], 'p' => $x['p'], 'v' => $v];
                    };
                    $res['clean'] = $pick($ok[0]);
                    $res['smoky'] = $pick($ok[count($ok) - 1]);
                }
                return $res;
            }
            if ($m === 'sens' || $m === 'tband') {
                $sf = __DIR__ . '/sensor.db';
                if (!is_file($sf)) { return $base + ['pts' => [], 'bands' => [], 'hours' => 0]; }
                $sdb = new SQLite3($sf, SQLITE3_OPEN_READONLY);
                $smin = (int)$sdb->querySingle('SELECT MIN(ts) FROM readings');
                if ($rr === 'all' && $smin) { $from = date('Y-m-d', $smin); $base['from'] = $from; }
                $t0 = strtotime($from);
                if ($m === 'sens') {
                    $hourly = ($rr === 'today');
                    $g = $hourly ? "strftime('%H', ts, 'unixepoch', 'localtime')" : "strftime('%Y-%m-%d', ts, 'unixepoch', 'localtime')";
                    $map = [];
                    $q = $sdb->query("SELECT $g k, AVG(temp) t, AVG(hum) u, AVG(pm25) p, MIN(temp) tn, MAX(temp) tx FROM readings WHERE ts >= $t0 GROUP BY k");
                    while ($r = $q->fetchArray(SQLITE3_ASSOC)) { $map[$r['k']] = $r; }
                    $keys = [];
                    if ($hourly) { for ($i = 0; $i < 24; $i++) { $keys[] = sprintf('%02d', $i); } }
                    else { for ($t = $t0; $t <= strtotime($to); $t = strtotime('+1 day', $t)) { $keys[] = date('Y-m-d', $t); } }
                    $pts = [];
                    $rd = function ($v, $d) { return $v === null ? null : round($v, $d); };
                    foreach ($keys as $k) {
                        $r = $map[$k] ?? null;
                        $pts[] = ['l' => $k, 't' => $r ? $rd($r['t'], 1) : null, 'u' => $r ? $rd($r['u'], 0) : null, 'p' => $r ? $rd($r['p'], 0) : null,
                                  'tn' => $r ? $rd($r['tn'], 1) : null, 'tx' => $r ? $rd($r['tx'], 1) : null];
                    }
                    $sdb->close();
                    return $base + ['hourly' => $hourly, 'pts' => $pts];
                }
                // tband: average detections per hour in each 2 C temperature band
                $th = [];
                $q = $sdb->query("SELECT strftime('%Y-%m-%d', ts, 'unixepoch', 'localtime') d, strftime('%H', ts, 'unixepoch', 'localtime') h, AVG(temp) t FROM readings WHERE ts >= $t0 GROUP BY d, h");
                while ($r = $q->fetchArray(SQLITE3_ASSOC)) { $th[] = $r; }
                $sdb->close();
                $cnt = [];
                foreach (rows($db, 'SELECT Date d, substr(Time,1,2) h, COUNT(*) c FROM detections WHERE Date >= ? AND Date <= ? GROUP BY Date, h', [$from, $to]) as $r) { $cnt[$r['d'] . $r['h']] = (int)$r['c']; }
                $acc = [];
                $hours = 0;
                foreach ($th as $r) {
                    if ($r['t'] === null) { continue; }
                    $lo = (int)(floor($r['t'] / 2) * 2);
                    $acc[$lo]['s'] = ($acc[$lo]['s'] ?? 0) + ($cnt[$r['d'] . $r['h']] ?? 0);
                    $acc[$lo]['n'] = ($acc[$lo]['n'] ?? 0) + 1;
                    $hours++;
                }
                ksort($acc);
                $b = [];
                foreach ($acc as $lo => $a) { $b[] = ['lo' => $lo, 'avg' => round($a['s'] / $a['n'], 1), 'n' => $a['n']]; }
                return $base + ['bands' => $b, 'hours' => $hours];
            }
            $cur = $ser($from, $to);
            $res = ['m' => $m, 'r' => $rr, 'from' => $from, 'to' => $to, 'v' => $cur['v'], 'total' => $tot($from, $to)];
            if (isset($cur['labels'])) { $res['labels'] = $cur['labels']; }
            if (isset($cur['grid'])) { $res['grid'] = $cur['grid']; }
            if ($n && $m !== 'disc' && $m !== 'month' && $m !== 'typical') {
                $pf = date('Y-m-d', $now - (2 * $n - 1) * 86400);
                $pt = date('Y-m-d', $now - $n * 86400);
                $res['pfrom'] = $pf;
                $res['pto'] = $pt;
                $res['prevTotal'] = $tot($pf, $pt);
                if ($m !== 'heat') { $pv = $ser($pf, $pt); $res['prev'] = $pv['v']; }
            }
            return $res;
        });
        echo json_encode(['status' => 'success'] + $out);
        $db->close();
        exit;
    }

    // Dawn chorus window: first bird of each day vs sunrise, who sings first, and when the chorus peaks relative to sunrise.
    if ($action === 'dawn') {
        $nn = ['7' => 7, '30' => 30, '90' => 90, 'all' => 0];
        $rr = (string)($_GET['r'] ?? '30');
        if (!isset($nn[$rr])) { $rr = '30'; }
        $out = cached($cacheDir, 'dw_' . md5($rr . '|' . date('Y-m-d')), 120, function () use ($db, $nn, $rr) {
            $now = time();
            $n = $nn[$rr];
            $to = date('Y-m-d', $now);
            $fd = (string)one($db, 'SELECT MIN(Date) FROM detections');
            $from = $n ? date('Y-m-d', $now - ($n - 1) * 86400) : ($fd !== '' ? $fd : $to);
            $days = [];
            for ($t = strtotime($from); $t <= strtotime($to); $t = strtotime('+1 day', $t)) {
                $s = sun_minutes($t + 43200);
                $days[date('Y-m-d', $t)] = ['d' => date('Y-m-d', $t), 'f' => null, 's' => $s[0], 'n' => null, 't' => null];
            }
            $who = [];
            foreach (rows($db, "SELECT Date d, MIN(Time) f, Com_Name n FROM detections WHERE Date >= ? AND Date <= ? AND Time >= '04:00:00' GROUP BY Date", [$from, $to]) as $r) {
                if (!isset($days[$r['d']])) { continue; }
                $days[$r['d']]['f'] = (int)substr($r['f'], 0, 2) * 60 + (int)substr($r['f'], 3, 2);
                $days[$r['d']]['t'] = substr($r['f'], 0, 5);
                $days[$r['d']]['n'] = $r['n'];
                $who[$r['n']] = ($who[$r['n']] ?? 0) + 1;
            }
            arsort($who);
            $first = [];
            foreach (array_slice($who, 0, 6, true) as $k => $c) { $first[] = ['name' => $k, 'c' => $c]; }
            // Detections in 15-minute steps from 90 min before to 180 min after sunrise (18 bins).
            $bins = array_fill(0, 18, 0);
            foreach (rows($db, "SELECT Date d, (CAST(substr(Time,1,2) AS INTEGER) * 60 + CAST(substr(Time,4,2) AS INTEGER)) / 15 q, COUNT(*) c FROM detections WHERE Date >= ? AND Date <= ? AND Time >= '04:00:00' AND Time < '12:00:00' GROUP BY d, q", [$from, $to]) as $r) {
                $s = $days[$r['d']]['s'] ?? null;
                if ($s === null) { continue; }
                $b = (int)floor(($r['q'] * 15 + 7.5 - $s + 90) / 15);
                if ($b >= 0 && $b < 18) { $bins[$b] += (int)$r['c']; }
            }
            return ['m' => 'dawn', 'r' => $rr, 'from' => $from, 'to' => $to, 'days' => array_values($days), 'first' => $first, 'bins' => $bins];
        });
        echo json_encode(['status' => 'success'] + $out);
        $db->close();
        exit;
    }

    // Arrival order of the birds on one morning (04:00-12:00).
    if ($action === 'dawnday') {
        $d = (string)($_GET['d'] ?? '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) {
            echo json_encode(['status' => 'error', 'message' => 'bad date']);
            exit;
        }
        $out = cached($cacheDir, 'dd_' . md5($d), $d === date('Y-m-d') ? 60 : 600, function () use ($db, $d) {
            $s = sun_minutes(strtotime($d) + 43200);
            $l = [];
            foreach (rows($db, "SELECT Com_Name n, MIN(Time) t, COUNT(*) c FROM detections WHERE Date = ? AND Time >= '04:00:00' AND Time < '12:00:00' GROUP BY Sci_Name ORDER BY t LIMIT 14", [$d]) as $r) {
                $l[] = ['n' => $r['n'], 't' => substr($r['t'], 0, 5), 'm' => (int)substr($r['t'], 0, 2) * 60 + (int)substr($r['t'], 3, 2), 'c' => (int)$r['c']];
            }
            return ['d' => $d, 's' => $s[0], 'list' => $l];
        });
        echo json_encode(['status' => 'success'] + $out);
        $db->close();
        exit;
    }

    if ($action === 'weather') {
        $now = time();
        $today = date('Y-m-d', $now);
        $yesterday = date('Y-m-d', $now - 86400);
        list($seasonName, $seasonStart) = season_info($now);

        $totalDet = (int)one($db, 'SELECT COUNT(*) FROM detections');
        $totalSp  = (int)one($db, 'SELECT COUNT(DISTINCT Sci_Name) FROM detections');
        $todayDet = (int)one($db, 'SELECT COUNT(*) FROM detections WHERE Date = ?', [$today]);
        $yestDet  = (int)one($db, 'SELECT COUNT(*) FROM detections WHERE Date = ? AND Time <= ?', [$yesterday, date('H:i:s', $now)]);
        $avgConf  = one($db, 'SELECT AVG(Confidence) FROM detections WHERE Date = ?', [$today]);

        $spCounts = cached($cacheDir, 'spcounts', 300, function () use ($db) {
            $m = [];
            foreach (rows($db, 'SELECT Sci_Name s, COUNT(*) c FROM detections GROUP BY Sci_Name') as $r) { $m[$r['s']] = (int)$r['c']; }
            return $m;
        });

        $todaySpecies = rows($db, 'SELECT Com_Name name, Sci_Name sci, COUNT(*) c, MAX(Time) last, MIN(Time) first, MAX(Confidence) conf FROM detections WHERE Date = ? GROUP BY Sci_Name ORDER BY c DESC', [$today]);
        $todaySp = count($todaySpecies);
        $topBird = $todaySpecies ? ['name' => $todaySpecies[0]['name'], 'c' => (int)$todaySpecies[0]['c']] : null;
        $firstBird = null;
        $rarest = null;
        foreach ($todaySpecies as $s) {
            if ($firstBird === null || $s['first'] < $firstBird['time']) { $firstBird = ['name' => $s['name'], 'time' => $s['first']]; }
            $tot = $spCounts[$s['sci']] ?? 0;
            if ($rarest === null || $tot < $rarest['total']) { $rarest = ['name' => $s['name'], 'total' => $tot]; }
        }

        $sun = sun_minutes($now);

        // Dawn chorus: first detection after 04:00 vs sunrise, last 30 days.
        $dawn = cached($cacheDir, 'dawn2_' . $today, 600, function () use ($db, $now) {
            $first = [];
            $who = [];
            foreach (rows($db, "SELECT Date d, MIN(Time) f, Com_Name n FROM detections WHERE Date >= ? AND Time >= '04:00:00' GROUP BY Date",
                          [date('Y-m-d', $now - 29 * 86400)]) as $r) { $first[$r['d']] = $r['f']; $who[$r['d']] = $r['n']; }
            $o = [];
            for ($i = 29; $i >= 0; $i--) {
                $t = $now - $i * 86400;
                $d = date('Y-m-d', $t);
                $s = sun_minutes($t);
                $f = isset($first[$d]) ? (int)substr($first[$d], 0, 2) * 60 + (int)substr($first[$d], 3, 2) : null;
                $o[] = ['d' => $d, 'f' => $f, 's' => $s[0], 'n' => $who[$d] ?? null, 't' => isset($first[$d]) ? substr($first[$d], 0, 5) : null];
            }
            return $o;
        });

        // Daily regulars: heard on every one of the last 7 days.
        $regulars = cached($cacheDir, 'regulars_' . $today, 600, function () use ($db, $now) {
            return rows($db, 'SELECT Com_Name name FROM detections WHERE Date >= ? GROUP BY Sci_Name HAVING COUNT(DISTINCT Date) >= 7 ORDER BY COUNT(*) DESC',
                        [date('Y-m-d', $now - 6 * 86400)]);
        });

        // Hourly temp / PM2.5 averages for today from our own sensor log.
        $sensorHourly = ['temp' => array_fill(0, 24, null), 'pm' => array_fill(0, 24, null), 'hum' => array_fill(0, 24, null)];
        if (is_file(__DIR__ . '/sensor.db')) {
            $sdb = new SQLite3(__DIR__ . '/sensor.db', SQLITE3_OPEN_READONLY);
            $res = $sdb->query('SELECT CAST(strftime(\'%H\', ts, \'unixepoch\', \'localtime\') AS INTEGER) h, AVG(temp) t, AVG(pm25) p, AVG(hum) u FROM readings WHERE ts >= '
                               . strtotime($today) . ' GROUP BY h');
            while ($r = $res->fetchArray(SQLITE3_ASSOC)) {
                $sensorHourly['temp'][(int)$r['h']] = round($r['t'], 1);
                $sensorHourly['pm'][(int)$r['h']] = round($r['p']);
                $sensorHourly['hum'][(int)$r['h']] = round($r['u']);
            }
            $sdb->close();
        }

        $hourly = array_fill(0, 24, 0);
        foreach (rows($db, 'SELECT substr(Time,1,2) h, COUNT(*) c FROM detections WHERE Date = ? GROUP BY h', [$today]) as $r) {
            $hourly[(int)$r['h']] = (int)$r['c'];
        }
        $peak = max($hourly);
        $busiest = $peak > 0 ? ['hour' => array_search($peak, $hourly), 'count' => $peak] : null;

        $byDay = [];
        foreach (rows($db, 'SELECT Date d, COUNT(*) c FROM detections WHERE Date >= ? GROUP BY Date', [date('Y-m-d', $now - 29 * 86400)]) as $r) {
            $byDay[$r['d']] = (int)$r['c'];
        }
        $days30 = [];
        for ($i = 29; $i >= 0; $i--) {
            $d = date('Y-m-d', $now - $i * 86400);
            $days30[] = ['d' => $d, 'c' => $byDay[$d] ?? 0];
        }

        $top = cached($cacheDir, 'top', 300, function () use ($db) {
            return rows($db, 'SELECT Com_Name name, COUNT(*) c FROM detections GROUP BY Sci_Name ORDER BY c DESC LIMIT 10');
        });
        $monthly = cached($cacheDir, 'monthly', 300, function () use ($db) {
            return rows($db, 'SELECT substr(Date,1,7) m, COUNT(*) c, COUNT(DISTINCT Sci_Name) s FROM detections GROUP BY m ORDER BY m');
        });

        $monthStart = date('Y-m-01', $now);
        $newThisMonth = (int)cached($cacheDir, 'newmonth', 120, function () use ($db, $monthStart) {
            return one($db, 'SELECT COUNT(*) FROM (SELECT Sci_Name, MIN(Date) f FROM detections GROUP BY Sci_Name HAVING f >= ?)', [$monthStart]);
        });

        // Firsts: new species (30 days), returning after 30+ days (7 days), season's first.
        $firsts = cached($cacheDir, 'firsts_' . $today, 60, function () use ($db, $now, $today, $seasonName, $seasonStart) {
            $firsts = [];
            $seen = [];
            $weekAgo = date('Y-m-d H:i:s', $now - 7 * 86400);   // an entry stays in the list for at most a week
            $add = function ($kind, $r, $note) use (&$firsts, &$seen, $now, $today, $db, $weekAgo) {
                if (isset($seen[$r['Sci_Name']]) || $r['f'] < $weekAgo) { return; }
                $seen[$r['Sci_Name']] = true;
                $firsts[] = [
                    'conf' => (float)one($db, 'SELECT MAX(Confidence) FROM detections WHERE Sci_Name = ? AND Date >= ?', [$r['Sci_Name'], substr($r['f'], 0, 10)]),
                    'kind' => $kind, 'name' => $r['Com_Name'], 'sci' => $r['Sci_Name'],
                    'ts' => $r['f'], 'age' => $now - strtotime($r['f']),
                    'days' => (int)round((strtotime($today) - strtotime(substr($r['f'], 0, 10))) / 86400),
                    'note' => $note,
                ];
            };
            foreach (rows($db, "SELECT Sci_Name, Com_Name, MIN(Date || ' ' || Time) f FROM detections GROUP BY Sci_Name HAVING f >= ? ORDER BY f DESC LIMIT 10",
                          [date('Y-m-d H:i:s', $now - 30 * 86400)]) as $r) {
                $add('new', $r, '');
            }
            foreach (rows($db, "SELECT Sci_Name, Com_Name, MIN(Date || ' ' || Time) f FROM detections WHERE Date >= ? GROUP BY Sci_Name",
                          [date('Y-m-d', $now - 7 * 86400)]) as $r) {
                $prior = one($db, "SELECT MAX(Date || ' ' || Time) FROM detections WHERE Sci_Name = ? AND (Date || ' ' || Time) < ?",
                             [$r['Sci_Name'], $r['f']]);
                if ($prior) {
                    $gap = (int)round((strtotime($r['f']) - strtotime($prior)) / 86400);
                    if ($gap >= 30) { $add('return', $r, $gap . ' days'); }
                }
            }
            foreach (rows($db, "SELECT Sci_Name, Com_Name, MIN(Date || ' ' || Time) f FROM detections WHERE Date >= ? GROUP BY Sci_Name ORDER BY f DESC LIMIT 12",
                          [$seasonStart]) as $r) {
                if ((int)one($db, 'SELECT COUNT(*) FROM detections WHERE Sci_Name = ? AND Date < ?', [$r['Sci_Name'], $seasonStart]) > 0) {
                    $add('season', $r, $seasonName);
                }
            }
            usort($firsts, function ($a, $b) { return strcmp($b['ts'], $a['ts']); });
            return array_slice($firsts, 0, 8);
        });

        $latest = null;
        $lr = rows($db, 'SELECT Date, Time, Com_Name, Sci_Name, Confidence, File_Name FROM detections ORDER BY Date DESC, Time DESC LIMIT 1');
        if ($lr) {
            $latest = $lr[0];
            $latest['ago'] = max(0, $now - strtotime($latest['Date'] . ' ' . $latest['Time']));
            $ribbons = [];
            foreach ($firsts as $f) {
                if ($f['sci'] === $latest['Sci_Name'] && $f['age'] < 36 * 3600) {
                    $ribbons[] = ['kind' => $f['kind'], 'note' => $f['note']];
                }
            }
            $latest['ribbons'] = $ribbons;
            $latest['today_count'] = 0;
            foreach ($todaySpecies as $s) {
                if ($s['sci'] === $latest['Sci_Name']) { $latest['today_count'] = (int)$s['c']; break; }
            }
        }

        // Alert events: detections of the last 15 min whose species is new / returning / season's first / rare (<= 10 ever).
        $events = [];
        foreach (rows($db, 'SELECT Date, Time, Com_Name, Sci_Name, Confidence, File_Name FROM detections WHERE Date >= ? ORDER BY Date DESC, Time DESC LIMIT 60',
                      [date('Y-m-d', $now - 900)]) as $r) {
            if ($now - strtotime($r['Date'] . ' ' . $r['Time']) > 900) { continue; }
            $kinds = [];
            foreach ($firsts as $f) {
                if ($f['sci'] === $r['Sci_Name'] && $f['age'] < 36 * 3600) { $kinds[] = $f['kind']; }
            }
            if (($spCounts[$r['Sci_Name']] ?? 99) <= 10) { $kinds[] = 'rare'; }
            if (!$kinds) { continue; }
            $events[] = ['key' => $r['Date'] . $r['Time'] . $r['Sci_Name'], 'name' => $r['Com_Name'], 'sci' => $r['Sci_Name'],
                         'time' => substr($r['Time'], 0, 5), 'conf' => (float)$r['Confidence'], 'kinds' => array_values(array_unique($kinds)),
                         'File_Name' => $r['File_Name'], 'Date' => $r['Date'], 'Time' => $r['Time'], 'Com_Name' => $r['Com_Name'], 'Confidence' => (float)$r['Confidence']];
            if (count($events) >= 8) { break; }
        }

        // Every detection of the last 15 min (for the optional "every detection" bubbles).
        $recent = [];
        foreach (rows($db, 'SELECT Date, Time, Com_Name, Sci_Name, Confidence, File_Name FROM detections WHERE Date >= ? ORDER BY Date DESC, Time DESC LIMIT 40',
                      [date('Y-m-d', $now - 900)]) as $r) {
            if ($now - strtotime($r['Date'] . ' ' . $r['Time']) > 900) { continue; }
            $recent[] = ['key' => $r['Date'] . $r['Time'] . $r['Sci_Name'], 'name' => $r['Com_Name'], 'sci' => $r['Sci_Name'],
                         'time' => substr($r['Time'], 0, 5), 'conf' => (float)$r['Confidence'], 'kinds' => [],
                         'File_Name' => $r['File_Name'], 'Date' => $r['Date'], 'Time' => $r['Time'], 'Com_Name' => $r['Com_Name'], 'Confidence' => (float)$r['Confidence']];
            if (count($recent) >= 12) { break; }
        }

        // Extra chart data (10 min cache): typical day, weekday rhythm, 7-day heatmap, species per day, confidence spread, discovery, temperature bands.
        $extra = cached($cacheDir, 'extra_' . $today, 600, function () use ($db, $now, $today) {
            $x = [];
            $d30 = date('Y-m-d', $now - 30 * 86400);
            $typ = array_fill(0, 24, 0);
            foreach (rows($db, 'SELECT substr(Time,1,2) h, COUNT(*) c FROM detections WHERE Date >= ? AND Date < ? GROUP BY h', [$d30, $today]) as $r) {
                $typ[(int)$r['h']] = round($r['c'] / 30, 1);
            }
            $x['typical'] = $typ;

            $wd = array_fill(0, 7, 0);
            foreach (rows($db, "SELECT CAST(strftime('%w', Date) AS INTEGER) w, COUNT(*) c, COUNT(DISTINCT Date) d FROM detections WHERE Date >= ? AND Date < ? GROUP BY w",
                          [date('Y-m-d', $now - 56 * 86400), $today]) as $r) {
                $wd[((int)$r['w'] + 6) % 7] = $r['d'] > 0 ? round($r['c'] / $r['d']) : 0;
            }
            $x['weekday'] = $wd;

            $heat = [];
            for ($i = 6; $i >= 0; $i--) { $t = $now - $i * 86400; $heat[date('Y-m-d', $t)] = ['d' => date('Y-m-d', $t), 'w' => ((int)date('w', $t) + 6) % 7, 'v' => array_fill(0, 24, 0)]; }
            foreach (rows($db, 'SELECT Date d, substr(Time,1,2) h, COUNT(*) c FROM detections WHERE Date >= ? GROUP BY Date, h', [date('Y-m-d', $now - 6 * 86400)]) as $r) {
                if (isset($heat[$r['d']])) { $heat[$r['d']]['v'][(int)$r['h']] = (int)$r['c']; }
            }
            $x['heat'] = array_values($heat);

            $pd = [];
            foreach (rows($db, 'SELECT Date d, COUNT(DISTINCT Sci_Name) s FROM detections WHERE Date >= ? GROUP BY Date', [date('Y-m-d', $now - 29 * 86400)]) as $r) { $pd[$r['d']] = (int)$r['s']; }
            $perDay = [];
            for ($i = 29; $i >= 0; $i--) { $d = date('Y-m-d', $now - $i * 86400); $perDay[] = ['d' => $d, 's' => $pd[$d] ?? 0]; }
            $x['perDay'] = $perDay;

            $ch = array_fill(0, 7, 0);
            foreach (rows($db, 'SELECT CAST((Confidence - 0.65) * 20 AS INTEGER) b, COUNT(*) c FROM detections WHERE Date >= ? AND Confidence >= 0.65 GROUP BY b', [$d30]) as $r) {
                $ch[min(6, (int)$r['b'])] += (int)$r['c'];
            }
            $x['confHist'] = $ch;

            $disc = [];
            $cum = 0;
            foreach (rows($db, 'SELECT substr(f,1,7) m, COUNT(*) c FROM (SELECT Sci_Name, MIN(Date) f FROM detections GROUP BY Sci_Name) GROUP BY m ORDER BY m') as $r) {
                $cum += (int)$r['c'];
                $disc[] = ['m' => $r['m'], 'n' => (int)$r['c'], 'cum' => $cum];
            }
            $x['discovery'] = $disc;

            // After dark: detections 21:00-04:30. A night belongs to the evening's date (a 01:20 call counts for the day before).
            $nd = "CASE WHEN Time < '04:30:00' THEN date(Date, '-1 day') ELSE Date END";
            $top = [];
            foreach (rows($db, "SELECT Com_Name n, COUNT(*) c, COUNT(DISTINCT $nd) nights FROM detections WHERE Time >= '21:00:00' OR Time < '04:30:00' GROUP BY Com_Name ORDER BY c DESC LIMIT 8") as $r) {
                $top[] = ['name' => $r['n'], 'c' => (int)$r['c'], 'nights' => (int)$r['nights']];
            }
            $days = [];
            for ($i = 29; $i >= 0; $i--) { $days[date('Y-m-d', $now - $i * 86400)] = count($days); }
            $g = [];
            foreach (rows($db, "SELECT Com_Name n, $nd nd, COUNT(*) c FROM detections WHERE (Time >= '21:00:00' OR Time < '04:30:00') AND Date >= ? GROUP BY n, nd",
                          [date('Y-m-d', $now - 29 * 86400)]) as $r) {
                if (!isset($days[$r['nd']])) { continue; }
                if (!isset($g[$r['n']])) { $g[$r['n']] = ['name' => $r['n'], 'v' => array_fill(0, 30, 0), 'sum' => 0]; }
                $g[$r['n']]['v'][$days[$r['nd']]] = (int)$r['c'];
                $g[$r['n']]['sum'] += (int)$r['c'];
            }
            usort($g, function ($a, $b) { return $b['sum'] - $a['sum']; });
            $x['night'] = ['top' => $top, 'grid' => array_slice($g, 0, 5), 'days' => array_keys($days)];

            // Detections per hour for each 2 C temperature band (own sensor log joined with detections).
            $bands = [];
            $hours = 0;
            if (is_file(__DIR__ . '/sensor.db')) {
                $sdb = new SQLite3(__DIR__ . '/sensor.db', SQLITE3_OPEN_READONLY);
                $res = $sdb->query("SELECT strftime('%Y-%m-%d', ts, 'unixepoch', 'localtime') d, strftime('%H', ts, 'unixepoch', 'localtime') h, AVG(temp) t FROM readings GROUP BY d, h");
                $th = [];
                while ($r = $res->fetchArray(SQLITE3_ASSOC)) { $th[] = $r; }
                $sdb->close();
                if ($th) {
                    $min = $th[0]['d'];
                    foreach ($th as $r) { if ($r['d'] < $min) { $min = $r['d']; } }
                    $cnt = [];
                    foreach (rows($db, 'SELECT Date d, substr(Time,1,2) h, COUNT(*) c FROM detections WHERE Date >= ? GROUP BY Date, h', [$min]) as $r) { $cnt[$r['d'] . $r['h']] = (int)$r['c']; }
                    $acc = [];
                    foreach ($th as $r) {
                        if ($r['t'] === null) { continue; }
                        $lo = (int)(floor($r['t'] / 2) * 2);
                        $acc[$lo]['s'] = ($acc[$lo]['s'] ?? 0) + ($cnt[$r['d'] . $r['h']] ?? 0);
                        $acc[$lo]['n'] = ($acc[$lo]['n'] ?? 0) + 1;
                        $hours++;
                    }
                    ksort($acc);
                    foreach ($acc as $lo => $a) { $bands[] = ['lo' => $lo, 'avg' => round($a['s'] / $a['n'], 1), 'n' => $a['n']]; }
                }
            }
            $x['tempBands'] = $bands;
            $x['tempHours'] = $hours;
            return $x;
        });

        echo json_encode([
            'status' => 'success',
            'extra' => $extra,
            'events' => $events,
            'recent' => $recent,
            'location' => defined('LOCATION_NAME') ? LOCATION_NAME : '',
            'lan' => is_lan(),
            'now' => date('Y-m-d H:i:s', $now),
            'season' => $seasonName,
            'totals' => ['detections' => $totalDet, 'species' => $totalSp],
            'today' => [
                'detections' => $todayDet, 'species' => $todaySp, 'yesterday' => $yestDet,
                'busiest' => $busiest, 'avgConf' => $avgConf === null ? null : (float)$avgConf,
                'topBird' => $topBird, 'firstBird' => $firstBird, 'rarest' => $rarest,
            ],
            'newThisMonth' => $newThisMonth,
            'latest' => $latest,
            'firsts' => $firsts,
            'todaySpecies' => $todaySpecies,
            'moon' => moon_info($now),
            'sun' => ['rise' => $sun[0] === null ? null : sprintf('%02d:%02d', intdiv($sun[0], 60), $sun[0] % 60),
                      'set' => $sun[1] === null ? null : sprintf('%02d:%02d', intdiv($sun[1], 60), $sun[1] % 60)],
            'dawn' => $dawn,
            'regulars' => $regulars,
            'sensorHourly' => $sensorHourly,
            'hourly' => $hourly,
            'days30' => $days30,
            'top' => $top,
            'monthly' => $monthly,
        ]);
        $db->close();
        exit;
    }

    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Unknown action']);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
