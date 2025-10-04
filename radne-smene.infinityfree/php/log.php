<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    echo "Niste ulogovani.";
    exit();
}

function my_log($message, $logsfilename)
{
    $path = $_SERVER['DOCUMENT_ROOT'] . "/logs/" . $logsfilename . ".txt";
    file_put_contents($path, $message . "\n", FILE_APPEND);
}
