<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: text/html; charset=UTF-8');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    include_once("db/connect_to_db.php");
} catch (Exception $e) {
    echo "Error: Unable to include database connection file. " . $e->getMessage();
    exit();
}

// // Check if user is logged in
// if (!isset($_SESSION['username']) || empty($_SESSION['admin_username'])) {
//     echo "Error: User not authenticated. Please log in.";
//     exit();
// }

try {
    $pdo = connectToDbWithPDO();

    if (!$pdo) {
        throw new Exception("Failed to connect to database");
    }

    $stmt = echoDataFromDB($pdo);

    if ($stmt) {
        closePDO($pdo, $stmt);
    }
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
    exit();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    exit();
}

function echoDataFromDB($pdo)
{
    try {
        if (!$pdo) {
            throw new Exception("Database connection is null");
        }

        $sql = "SELECT `PolID`, `Pol` FROM pol";
        $stmt = $pdo->prepare($sql);

        if (!$stmt) {
            throw new Exception("Failed to prepare SQL statement");
        }

        $stmt->execute();
        $svipodaci = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($svipodaci === false) {
            throw new Exception("Failed to fetch data from database");
        }

        if (empty($svipodaci)) {
            echo "<p>No data found in the database.</p>";
            return $stmt;
        }

        // Fixed HTML structure - your original had malformed table


        foreach ($svipodaci as $row_podatak) {
            // Sanitize output to prevent XSS
            $polId = htmlspecialchars($row_podatak['PolID'], ENT_QUOTES, 'UTF-8');
            $naziv = htmlspecialchars($row_podatak['Pol'], ENT_QUOTES, 'UTF-8');

            echo "
            
                <fieldset>
                    <label style='margin-bottom: 15px;'>
                        <input type='radio' name='pol' class='check-tap' style='float: left; margin-left: 20px; margin-right: 10px;' value='" . $polId . "' />
                        <span class='label-color' style='float: left;'>" . $naziv . "</span><br>                       
                    </label><br>
                </fieldset>
             
            
            
            ";
        }



        return $stmt;
    } catch (PDOException $e) {
        echo "Database Error: " . $e->getMessage();
        return null;
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        return null;
    }
}

function closePDO($pdo, $stmt)
{
    try {
        if ($stmt) {
            $stmt->closeCursor();
        }
        if ($pdo) {
            $pdo = null;
        }
    } catch (Exception $e) {
        // Log error but don't display to user for cleanup errors
        error_log("Error during cleanup: " . $e->getMessage());
    }
}
