<?php
// Copy this file to config.php and edit. config.php is git-ignored (keeps your location and LAN addresses private).

// BirdNET-Pi database (opened read-only, never modified).
define('DB_FILE', '/home/pi/BirdNET-Pi/scripts/birds.db');

// Optional local sensor returning JSON like {"temp":"18","hum":"54","pm25":"37","pm10":"47","noise":"44"}.
// Leave as is if you have none: the header shows "sensor offline".
define('SENSOR_URL', 'http://192.168.0.2/getdata');

// Your location, used for sunrise/sunset and the dawn chorus chart.
define('LAT', 28.6139);
define('LON', 77.2090);

// Optional place name shown under the title (e.g. 'Town, Country'). Leave empty to hide it.
define('LOCATION_NAME', '');
