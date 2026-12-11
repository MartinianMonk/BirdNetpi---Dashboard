# Bird Weather

A fixed, no-scroll dashboard for [BirdNET-Pi](https://github.com/mcguirepr89/BirdNET-Pi), built to sit on an old iPad (iOS 12 Safari, 1024x768 landscape) as a bird "weather station".

- Latest detection with large photo, play button, spectrogram and rotating facts
- Today's numbers: detections, species, busiest hour, bird of the day, first light, rarest bird
- Header: date, time, moon phase, season, optional air sensor (temp, humidity, PM2.5, noise)
- Rotator for new / returning / heard-today birds, with a permanent name list (tap a name to open that bird)
- 16 swipeable charts: activity by hour, 7-day heatmap, detections per day, top birds today, typical day vs today, top 10 all time, species per day, weekly rhythm, species per month, confidence spread, dawn chorus (tap a dot to see which bird was first that day), after dark (birds heard 21:00–04:30), night calendar (who called on which of the last 30 nights), species discovery, temperature and air today, activity by temperature in 2 °C bands (the last two need your own sensor)
- **Data box**: tap the chart box at the bottom or any of the top tiles to open a floating window with a bigger view. Every chart has the same range row (Today, 7 days, 30 days, 90 days, All time; ranges that make no sense for a chart are greyed out), a Compare button that draws the period just before as a dashed line, tap-a-bar for exact values, plain-language "what this shows" text and live sentences built from your own numbers. Five charts also have a bird button to look at one species only. Swipe left or right (or use the arrows) to move to the next chart. The tiles open the matching chart (for example Bird of the day opens the top birds, First light opens the full Dawn chorus view with arrival order, who sings first and the chorus shape around sunrise). Sensor charts only reach back as far as the sensor log exists. More charts link the birds to other data: activity by air quality, humidity and moon phase (all adjusted for time of day, with a low-data note while the log is short), species mix and day-by-day views against air quality, the cleanest against the smokiest day, a day lined up on sunrise, the full list of every bird heard (also behind the All birds button in the header) and a season tracker showing who has gone quiet. A link in these charts is a hint, not a cause. The window is read-only and fetches each range from `api.php?action=detail` (cached 60 s)
- Header: Refresh, Settings and the breathing "Listening" pill (green when BirdNET is recording and analysing fresh audio, amber for a warning, red for "Not listening", "No audio" or "No connection")
- Settings window: big switches for Alerts, Alert sound, Detection beep (short beeps when new detections arrive), Moon alert (bubble on new and full moon days), Dim and Keep awake, plus a row that opens the Pi status window. A dot on the Settings button shows when the Pi is not healthy
- Pi status window: temperature, memory, swap, CPU load, disk, Wi-Fi signal, power (under-voltage), uptime, biggest memory users and BirdNET service health; refreshes every 5 s while open
- Weather and moon window (tap the sensor readings or the moon text): your own sensor first (temperature and trend, humidity, PM2.5, PM10, noise, feels-like, dew point, hourly chart, pressure once a BME280 is added), then sun and moon times, then a clearly labelled internet forecast from Open-Meteo
- Bird viewer (tap any photo or bird name) also shows a 24-hour ring clock for that bird over the last 90 days (night 21:00–04:30 shaded)
- Tonight panel (tap the Night pill next to Listening): birds heard since sunset with counts, last time and best confidence, plus a 24-hour ring clock per species over 90 days (night 21:00–04:30 shaded)
- Restart Pi button inside the Pi window (asks to confirm, then reboots the Pi; no login, so anyone on your LAN who opens the page can use it). Needs passwordless `sudo` for the dashboard user
- Swipe the rotator left or right for the next or previous bird; tap a bird's name or photo to open its details
- Tap any photo for a full viewer with details and sound
- Page colours follow the bird in the big photo; Dim button; Awake button (keeps the iPad screen on)
- Up to 20 facts per bird from Wikipedia, cached 30 days

The database is opened **read-only**. Nothing in BirdNET-Pi is modified.

## Requirements

- A Raspberry Pi running BirdNET-Pi
- PHP 8+ with `sqlite3` and `curl` extensions (`sudo apt install php-cli php-sqlite3 php-curl`)
- Optional: `ffmpeg`, only to rebuild `keep.mp4`

## Install

```sh
git clone <this repo> ~/bird-dashboard
cd ~/bird-dashboard
cp config.example.php config.php
nano config.php          # set DB_FILE, SENSOR_URL (optional), LAT, LON
mkdir -p cache && chmod 775 cache
php -S 0.0.0.0:8090      # quick test, then open http://<pi-ip>:8090/
```

Run it permanently with systemd. Create `/etc/systemd/system/bird-dashboard.service`:

```ini
[Unit]
Description=Bird Weather dashboard
After=network.target

[Service]
User=pi
WorkingDirectory=/home/pi/bird-dashboard
Environment=PHP_CLI_SERVER_WORKERS=3
ExecStart=/usr/bin/php -S 0.0.0.0:8090
Restart=always

[Install]
WantedBy=multi-user.target
```

```sh
sudo systemctl daemon-reload
sudo systemctl enable --now bird-dashboard
```

`PHP_CLI_SERVER_WORKERS=3` stops a slow Wikipedia fetch from blocking page refreshes. Do not use port 8080 if BirdNET-Pi or other services already use it. Recordings are played from BirdNET-Pi's web server on port 80.

## Location, bubbles and network

- Set `LOCATION_NAME` in `config.php` to show a place name under the title.
- Settings, **Every detection**: a bubble for each bird heard (up to 3 at a time; more than 3 in one update become one summary bubble). It checks every 20 seconds.
- Raspberry Pi status and Restart work only for devices on the home network. From anywhere else the server refuses them and the Settings row is greyed out. The rest of the dashboard has no login.

## Phones

On a phone (portrait, or any screen under 500 px tall) the page switches to one scrolling column: tiles two across, then the current bird, the new/returning lists and the chart. Windows open full-screen. The iPad layout is unchanged. Keep it on your home network: there is no login.

## iPad

1. Safari: open `http://<pi-ip>:8090/`
2. Share, **Add to Home Screen**, name it, **Add**. Launch from the icon (full screen).
3. Settings, Display & Brightness, **Auto-Lock: Never**, and keep the iPad plugged in.
4. After each launch tap **Awake** once (the button shows "Awake: ON"). iOS 12 needs a tap to start the keep-awake video. This is a best effort; Auto-Lock Never is the reliable part.

## Alerts

Bubbles with a chime appear for new species, returning birds (30+ days away), a season's first, and rare visitors (10 or fewer detections ever). The header pills `Alerts` and `Sound` switch them on and off (remembered on the iPad). iOS only allows sound after a touch, so tap the screen once after each launch. Tap a bubble for the bird's viewer, which also links to its eBird page.

## Refresh intervals

| What | Every |
|------|-------|
| Detections, tiles, charts | 20 s |
| Sensor | 30 s (logged to `sensor.db` every 5 min) |
| Clock, date, moon | 15 s |
| Hero fact / rotator bird / chart swipe | 15 s / 12 s / 20 s |
| Server caches | counts, top, monthly 5 min; dawn, regulars 10 min; firsts 60 s; photos forever; facts 30 days |

## Sensor log (optional)

The dashboard logs a sensor reading every 5 minutes into `sensor.db` only while a page is open. To log around the clock, add a cron job (`crontab -e`):

```
*/5 * * * * /usr/bin/php /home/pi/bird-dashboard/log-sensor.php >/dev/null 2>&1
```

## Internet forecast and privacy

Opening the weather window asks Open-Meteo (no account or key) for a forecast. Your latitude and longitude, rounded to about 1 km, are sent to them; nothing else, and only when the window opens. Results are cached for 30 minutes. Nothing is sent otherwise, and the Open-Meteo section says "Forecast unavailable" if the request fails.

## Config

`config.php` is git-ignored so your location and LAN addresses stay private. See `config.example.php`.

## Credits

Bird photos and facts come from Wikipedia / Wikimedia Commons (CC BY-SA) via the BirdNET-Pi image API. Cached files are not part of this repository.

## Licence

MIT, see `LICENSE`.
