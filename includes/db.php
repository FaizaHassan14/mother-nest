<?php
// one database connection, used by every page
$conn = mysqli_connect('localhost', 'root', '', 'mother_nest');
if (!$conn) {
    die('Sorry, the database is not running. Start MySQL in XAMPP and try again.');
}
mysqli_set_charset($conn, 'utf8mb4');

// short way to print text safely (stops HTML in user input breaking the page)
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// short way to show a date like "Thu, 26 Nov 2026"
function show_date($date) {
    if (!$date) return '';
    $d = date_create($date);
    return $d ? date_format($d, 'D, j M Y') : $date;
}
