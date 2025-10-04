<?php

// echo json_encode(["error" => "test"]);
// exit();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Enable error reporting for debugging
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include_once("../db/connect_to_db.php");
// mylog("including connect");

// Check if POST data exists
if (!isset($_POST['firstname']) || !isset($_POST['lastname']) || !isset($_POST['username']) || !isset($_POST['password']) || !isset($_POST['usertype']) || !isset($_POST['polid'])) {
    echo json_encode(["error" => "Missing required fields"]);
    exit();
}

$firstname = trim($_POST['firstname']);
$lastname = trim($_POST['lastname']);
$username = trim($_POST['username']);
$userinputpassword = trim($_POST['password']);
$usertype = trim($_POST['usertype']);
$polid = trim($_POST['polid']);

//echo json_encode(["debug" => $usertype . ", " . $userinputpassword . ", " . $username . ", " . $lastname . ", " . $firstname]);


// Validate input
if (empty($firstname) || empty($lastname) || empty($username) || empty($userinputpassword) || empty($usertype)) {
    echo json_encode(["error" => "All fields are required"]);
    exit();
}


$hashedpassword = password_hash($userinputpassword, PASSWORD_DEFAULT);

$pdo = connectToDBWithPDO();

authorizeUser($firstname, $lastname, $username, $hashedpassword, $userinputpassword, $usertype, $polid, $pdo);

// //password is hashed using password_hash() function which adds salt to hashed password
function authorizeUser($firstname, $lastname, $username, $hashedpassword, $userinputpassword, $usertype, $polid, $pdo)
{
    //TODO: maybe. ako vec postoji ime i prezime, sta onda? da li se pravi novi nalog ili se pita korisnik da proveri da li je nalog njen? u drugom slucaju treba mi email
    // if(userFullNameExists()){
    //     echo json_encode(["error"=>"Vec postoji nalog sa tim imenom."]);
    // }
    // $index = intval(file_get_contents("../../text.txt"));
    // file_put_contents("../../text.txt", ++$index);
    // echo json_encode(["error" => $index]);
    // exit();

    $exists = usernameExists($username, $pdo);

    if ($exists === true) {
        echo json_encode(["error" => "Korisničko ime već postoji. Odaberite drugo."]);
        exit();
    }
    if ($exists === false) {
        signUpUser($firstname, $lastname, $username, $hashedpassword, $usertype, $polid, $pdo);
        $loginresult = logInUserUsingUsername($username, $firstname, $lastname, $userinputpassword, $pdo);
        if ($loginresult === "Unsuccessful login") {
            echo json_encode(["error" => "Nije uspela prijava nakon napravljenog naloga."]);
            exit();
        } else {
            if ($loginresult === "Success") {
                $_SESSION['firstname'] = $firstname;
                $_SESSION['lastname'] = $lastname;
                $_SESSION['username'] = $username;
                echo json_encode(["redirect" => "/home_page.php"]);
                exit();
            }
        }
    }
}


function usernameExists($username, $pdo)
{

    $checkSqlUsername = "SELECT COUNT(*) FROM korisnik WHERE Username = :username";

    $checkStmtUsername = $pdo->prepare($checkSqlUsername);

    $checkStmtUsername->execute(["username" => $username]);

    $rowCount = $checkStmtUsername->fetchColumn();

    return ($rowCount > 0) ? true : false;
}

function signUpUser($firstname, $lastname, $username, $hashedpassword, $usertype, $polid, $pdo)
{
    try {

        $sql = "INSERT INTO korisnik (`Ime`, `Prezime`, `Username`, `LozinkaHash`, `FK_TipKorisnikaID`, `FK_PolID`) VALUES (:firstname, :lastname, :username, :hashedpassword, :tipkorisnikaid, :polid)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["firstname" => $firstname, "lastname" => $lastname, "username" => $username, "hashedpassword" => $hashedpassword,  "tipkorisnikaid" => $usertype, "polid" => $polid]);

        if ($stmt->rowCount() === 0) {
            echo json_encode(["error" => "No rows affected"]);
            exit();
        }
    } catch (PDOException $e) {
        echo json_encode(["error" => "Database error: " . $e->getMessage()]);
        exit();
    }
}

function logInUserUsingUsername($username, $firstname, $lastname, $userinputpassword, $pdo)
{
    try {
        $sqlLogin = "SELECT `KorisnikID`, `LozinkaHash` FROM korisnik WHERE Username = :username";
        $stmtLogin = $pdo->prepare($sqlLogin);
        $stmtLogin->execute(["username" => $username]);

        $loginpodaci = $stmtLogin->fetch(PDO::FETCH_ASSOC);

        if (empty($loginpodaci)) {
            return "Unsuccessful login";
        }

        //WORKING ON:
        // echo json_encode(["debug" => $loginpodaci]);
        // exit();

        $hashedpassword = $loginpodaci["LozinkaHash"];
        $korisnikid = $loginpodaci["KorisnikID"];

        if (password_verify($userinputpassword, $hashedpassword)) {
            session_regenerate_id(true);
            $_SESSION['username'] = $username;
            $_SESSION['lastname'] = $lastname;
            $_SESSION['firstname'] = $firstname;

            setcookie("username", $username, time() + 60 * 60 * 24 * 30 * 12, "/");
            setcookie("firstname", $firstname, time() + 60 * 60 * 24 * 30 * 12, "/");
            setcookie("lastname", $lastname, time() + 60 * 60 * 24 * 30 * 12, "/");
            setcookie("korisnikid", $korisnikid, time() + 60 * 60 * 24 * 30 * 12, "/");

            return "Success";
        } else {
            if (isset($_COOKIE['username'])) {
                session_unset();
                session_destroy();

                setcookie("username", "", time() - 3600, "/");
                setcookie("firstname", "", time() - 3600, "/");
                setcookie("lastname", "", time() - 3600, "/");
                setcookie("korisnikid", "", time() - 3600, "/");
            }
            return "Unsuccessful login";
        }
    } catch (Exception $e) {
        return "Unsuccessful login";
    }
}


function mylog($message)
{
    error_log($message, 3, "/server_logs/debug.log");
}
