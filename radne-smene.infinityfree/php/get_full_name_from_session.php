<?php
//echo json_encode(["fullname" => "ime i prezime"]);


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_COOKIE['username'])) {
    $_SESSION['username'] = $_COOKIE['username'];
    $_SESSION['firstname'] = $_COOKIE['firstname'];
    $_SESSION['lastname'] = $_COOKIE['lastname'];
}

if (!isset($_SESSION['firstname'])) {
    echo json_encode(["error" => "firstname not set"]);
    exit();
}
if (!isset($_SESSION['lastname'])) {
    echo json_encode(["error" => "lastname not set"]);
    exit();
}
if (isset($_SESSION['firstname']) && isset($_SESSION['lastname'])) {
    $fullname = $_SESSION['firstname'] . " " . $_SESSION['lastname'];
    echo json_encode(["fullname" => $fullname]);
    exit();
}
