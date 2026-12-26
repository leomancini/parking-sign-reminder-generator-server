<?php
// Reads a photo of a parking sign and returns a calendar reminder to move the car.
require __DIR__ . '/../lib/claude.php';

const INSTRUCTIONS = <<<'TEXT'
If a time and date is found, set timeAndDateFound to true, otherwise set to false.

Respond with valid text for ICS files, with nothing else before or after the valid ICS event file text. Do not include ```ics or ```.

Always use this exact format for the ICS file: BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Leo Mancini Design//Parking Sign Reminder Generator//EN
METHOD:PUBLISH
CALSCALE:GREGORIAN
BEGIN:VEVENT
UID:parking-calendar-XXXXXXTXXXXXXZ@leo.gd
DTSTAMP:XXXXXXTXXXXXXZ
DTSTART;TZID=America/New_York:XXXXXXTXXXXXXZ (30 mins before the start of the parking restriction)
DTEND;TZID=America/New_York:XXXXXXTXXXXXXZ (30 mins max duration)
SUMMARY:Move car before XX:XX AM/PM
DESCRIPTION:Automated reminder to move car before parking restriction starts
STATUS:CONFIRMED
END:VEVENT
END:VCALENDAR
TEXT;

const REQUEST_TEXT = <<<'TEXT'
Assume US EASTERN TIME ZONE and include US EASTERN TIME ZONE in the ICS data, assume the next closest day after {{today}} (but not today), generate the text for an ICS file for 30 mins before the time of the start of the restriction to remind me to move the car before the parking restriction starts
TEXT;

allow_cors();
ini_set('memory_limit', '1G');

if (request_path() !== '/generate-reminder' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    not_found();
}

$photo = json_body()['base64Image'] ?? '';
if (!is_string($photo) || $photo === '') {
    send_json(['error' => 'No image data provided'], 400);
}

$today = (new DateTime('now', new DateTimeZone('America/New_York')))->format('l, F j, Y');

try {
    send_json(ask_claude(
        INSTRUCTIONS,
        [image_block($photo), ['type' => 'text', 'text' => str_replace('{{today}}', $today, REQUEST_TEXT)]],
        object_schema([
            'timeAndDateFound' => ['type' => 'boolean'],
            'calendarFileData' => ['type' => 'string'],
        ])
    ));
} catch (Exception $error) {
    error_log($error->getMessage());
    send_json(['error' => $error->getMessage()], 500);
}
