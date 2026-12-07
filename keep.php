<?php
// Serves keep.mp4 with HTTP Range support. iOS Safari will not play a video unless the server answers byte ranges with 206,
// and PHP's built-in server (php -S) does not do that for static files.
$f = __DIR__ . '/keep.mp4';
if (!is_file($f)) { http_response_code(404); exit; }
$size = filesize($f);
$start = 0;
$end = $size - 1;
header('Content-Type: video/mp4');
header('Accept-Ranges: bytes');
header('Cache-Control: public, max-age=86400');
if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
    if ($m[1] !== '') { $start = (int)$m[1]; }
    if ($m[2] !== '') { $end = min((int)$m[2], $size - 1); }
    if ($m[1] === '' && $m[2] !== '') { $start = max(0, $size - (int)$m[2]); $end = $size - 1; }
    if ($start > $end || $start >= $size) {
        http_response_code(416);
        header('Content-Range: bytes */' . $size);
        exit;
    }
    http_response_code(206);
    header('Content-Range: bytes ' . $start . '-' . $end . '/' . $size);
}
header('Content-Length: ' . ($end - $start + 1));
$h = fopen($f, 'rb');
fseek($h, $start);
echo fread($h, $end - $start + 1);
fclose($h);
