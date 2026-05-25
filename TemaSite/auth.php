<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "vetcare");

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Conexiune la DB eșuată."]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!empty($data['username']) && !empty($data['email']) && !empty($data['password'])) {
        $username = $conn->real_escape_string($data['username']);
        $email = $conn->real_escape_string($data['email']);
        $password = password_hash($data['password'], PASSWORD_DEFAULT); // Criptare securizată
        $token = bin2hex(random_bytes(16)); // Generare token unic pentru email

        // Verificăm dacă email-ul există deja
        $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
        if ($check->num_rows > 0) {
            echo json_encode(["success" => false, "message" => "Acest email este deja înregistrat!"]);
            exit;
        }

        $sql = "INSERT INTO users (username, email, password, token, is_active) VALUES ('$username', '$email', '$password', '$token', 0)";
        
        if ($conn->query($sql)) {
            // Generăm automat link-ul dinamic în funcție de numele folderului tău
            $link = "http://localhost/TemaSite/verify.php?token=" . $token;
            
            // Trimitem email (pe localhost se va simula trimiterea)
            $to = $email;
            $subject = "Activare Cont VetCare";
            $message = "Salut $username,\n\nApasă pe link-ul de mai jos pentru a-ți activa contul VetCare:\n" . $link;
            @mail($to, $subject, $message, "From: no-reply@vetcare.com");

            echo json_encode([
                "success" => true, 
                "message" => "Cont creat cu succes! Verifică email-ul pentru activare.",
                "debug_link" => $link // Trimitem link-ul și aici ca să poți simula click-ul direct din pagină la prezentare!
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Eroare la înregistrarea în baza de date."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Date incomplete."]);
    }
}
$conn->close();
?>