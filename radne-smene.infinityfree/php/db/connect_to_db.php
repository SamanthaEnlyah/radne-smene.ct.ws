<?php

function connect()
{

    $data = getDataFromEnv();
    $conn = mysqli_connect($data["host"], $data["username"], $data["password"], $data["dbname"]);
    if (!$conn) echo "db connection error";
    else return $conn;
}

function getDataFromEnv()
{

}


function connectToDBWithPDO()
{
    $dbdata = getDataFromEnv();

    $dsn = 'mysql:host=' . $dbdata["host"] . ';dbname=' . $dbdata["dbname"] . ';charset=utf8mb4';
    $user = $dbdata["username"];
    $pass = $dbdata["password"];


    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //echo "conn succeeded";
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
    return $pdo;
}
