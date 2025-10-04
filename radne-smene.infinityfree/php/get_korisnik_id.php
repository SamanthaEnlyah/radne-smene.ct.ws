<?php
function getKorisnikID()
{
    // echo "KORISNIK: " . $_SESSION['username'];
    if (isset($_SESSION['username'])) {

        $username = $_SESSION['username'];
        // echo "username: " . $username;
        // echo $username;
        if (!empty($_SESSION['username'])) {
            $pdo = connectToDBWithPDO();
            $sql = "SELECT KorisnikID FROM korisnik WHERE HEX(Username) = HEX(:username)";
            $stmt = $pdo->prepare($sql);

            $stmt->execute(["username" => $username]);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch result set
            //if ($result->num_rows > 0) {
            foreach ($result as $row) {
                $id = $row["KorisnikID"];
                $stmt = null;
                $pdo = null;
                return $id;
            }
        } else {
            echo json_encode(["error" => "Username je prazan string."]);
            exit();
        }
    }
    // else {
    //     echo json_encode(["error" => "Sesija nije postavljena."]);
    //     exit();
    // }
}
