<?php

try {

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    include_once("../db/connect_to_db.php");

    // Check if POST data exists
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        echo json_encode(["error" => "Ukucaj sve podatke."]);
        exit();
    }

    $username = trim($_POST['username']);
    $userinputpassword = trim($_POST['password']);

    // Validate input
    if (empty($username) || empty($userinputpassword)) {
        echo json_encode(["error" => "Sva polja su obavezna."]);
        exit();
    }


    //$hashedpassword = password_hash($userinputpassword, PASSWORD_DEFAULT);


    $pdo = connectToDBWithPDO();

    logInUserUsingUsername($username, $userinputpassword, $pdo);
} catch (Exception $e) {
    echo json_encode(["error" => "Greška prilikom prijavljivanja. " . $e->getMessage()]);
    exit();
}

// function hashName($name)
// {
//     $trimmedname = trim($name);
//     return hash('sha256', $trimmedname);
// }


function logInUserUsingUsername($username, $userinputpassword, $pdo)
{
    try {


        $sqlLogin = "SELECT `KorisnikID`, `Ime`, `Prezime`, `LozinkaHash` FROM korisnik WHERE Username = :username";
        $stmtLogin = $pdo->prepare($sqlLogin);
        $stmtLogin->execute(["username" => $username]);

        $loginpodaci = $stmtLogin->fetch(PDO::FETCH_ASSOC);

        if (empty($loginpodaci)) {
            echo json_encode(["error" => "Nije pronađen korisnik u bazi."]);
            exit();
        }

        $hashedpassword = $loginpodaci["LozinkaHash"];
        $firstname = $loginpodaci["Ime"];
        $lastname = $loginpodaci["Prezime"];
        $korisnikid = $loginpodaci["KorisnikID"];

        if (password_verify($userinputpassword, $hashedpassword)) {

            $_SESSION['firstname'] = $firstname;
            $_SESSION['lastname'] = $lastname;
            $_SESSION['username'] = $username;



            setcookie("username", $username, time() + 60 * 60 * 24 * 30 * 12, "/");
            setcookie("firstname", $firstname, time() + 60 * 60 * 24 * 30 * 12, "/");
            setcookie("lastname", $lastname, time() + 60 * 60 * 24 * 30 * 12, "/");
            setcookie("korisnikid", $korisnikid, time() + 60 * 60 * 24 * 30 * 12, "/");
            echo json_encode(["redirect" => "/home_page.php"]); //TODO: change to url radne-smene.rf.gd
            exit();
        } else {
            setcookie("username", "", time() - 3600, "/");
            setcookie("firstname", "", time() - 3600, "/");
            setcookie("lastname", "", time() - 3600, "/");
            setcookie("korisnikid", "", time() - 3600, "/");
            echo json_encode(["error" => "Neuspeo pokusaj logovanja."]);
            exit();
        }
    } catch (Exception $e) {
        echo json_encode(["error" => "Neuspeo pokusaj logovanja."]);
        exit();
    }
}
