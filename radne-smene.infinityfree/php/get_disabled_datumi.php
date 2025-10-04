<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//CONNECTION TO DATABASE
include_once("db/connect_to_db.php");

$dbdata = getDataFromEnv();

$dsn = 'mysql:host=' . $dbdata["host"] . ';dbname=' . $dbdata["dbname"] . '';
$user = $dbdata["username"];
$pass = $dbdata["password"];

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "conn succeeded";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$korisnikid = getKorisnikID();

$sql = "SELECT Datum FROM smena WHERE Datum IS NOT NULL AND Datum <> '0000-00-00' AND FK_KorisnikID_S = :userid";
$stmt = $pdo->prepare($sql);
$stmt->execute(["userid" => $korisnikid]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
$datumi = [];
foreach ($results as $datum) {
    array_push($datumi, $datum);
}

echo json_encode($datumi);



function getKorisnikID()
{
    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
        if (!empty($username)) {
            $conn2 = connect();
            $sql = "SELECT KorisnikID FROM korisnik WHERE Username = ?";
            $stmt = $conn2->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result(); // Fetch result set
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $id = $row["KorisnikID"];
                $stmt->close();
                $conn2->close();
                return $id;
            }
        } else {
            json_encode(["error" => "Username nije postavljen."]);
            exit();
        }
    } else {
        json_encode(["error" => "Sesija nije postavljena, korisnik nije ulogovan."]);
        exit();
    }
}
