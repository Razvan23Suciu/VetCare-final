<?php
error_reporting(0);
ini_set('display_errors', 0);
ini_set('session.cookie_path', '/');
session_start();
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "vetcare");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Eroare conexiune DB: " . $conn->connect_error]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['email']) && !empty($data['password'])) {
    
    $email = $conn->real_escape_string(trim($data['email']));

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // verifica is_active 
        if (isset($user['is_active']) && $user['is_active'] == 0) {
            echo json_encode(["success" => false, "message" => "Contul nu a fost activat!"]);
            exit;
        }

        $passwordInput = $data['password'];
        $passwordDB    = $user['password'];

        $passwordOk = false;

        if (strlen($passwordDB) === 32) {
            $passwordOk = (md5($passwordInput) === $passwordDB);
        } elseif (strlen($passwordDB) === 60 || strpos($passwordDB, '$2y$') === 0) {
            $passwordOk = password_verify($passwordInput, $passwordDB);
        } else {
            $passwordOk = ($passwordInput === $passwordDB);
        }

        if ($passwordOk) {
            // salvam sesiunea utilizatorului
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['username']   = $user['username'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['logged_in']  = true;

            echo json_encode(["success" => true, "message" => "Autentificare reușită! Te redirecționăm...", "username" => $user['username'], "user_id" => $user['id']]);
        } else {
            echo json_encode(["success" => false, "message" => "Parolă incorectă!"]);
        }

    } else {
        echo json_encode(["success" => false, "message" => "Nu există un cont cu acest email!"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Date incomplete."]);
}

$conn->close();
?>
