<?php
session_start();
header("Content-Type: application/json");
$host = "localhost";
$user = "root";
$pass = "";
$db   = "vetcare";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Conexiune eșuată la DB"]));
}

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'POST': // CREATE
        $data = json_decode(file_get_contents("php://input"), true);
        if(!empty($data['name']) && !empty($data['phone']) && !empty($data['date']) && !empty($data['doctor'])) {
             $user_id = $_SESSION['user_id'] ?? null;
              $stmt = $conn->prepare("INSERT INTO appointments (name, phone, appointment_date, doctor, message, user_id) VALUES (?, ?, ?, ?, ?, ?)");
             $stmt->bind_param("sssssi", $data['name'], $data['phone'], $data['date'], $data['doctor'], $data['message'], $user_id);
            if($stmt->execute()) {
                // trimiterea de email la inserare cu succes
                $to = "vetcare@office.com"; // Email-ul clinicii sau al clientului 
                $subject = "Programare Noua VetCare";
                $msg = "Clientul " . $data['name'] . " a solicitat o programare pe data de " . $data['date'];
                $headers = "From: webmaster@vetcare.com";
                // mail($to, $subject, $msg, $headers)

                echo json_encode(["success" => true, "message" => "Programare salvată cu succes!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Eroare la salvare."]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Date incomplete."]);
        }
        break;

    case 'GET': // READ
        $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$result = $conn->query("SELECT * FROM appointments WHERE user_id = $user_id ORDER BY created_at DESC");
        $appointments = [];
        while($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
        echo json_encode($appointments);
        break;

    case 'PUT': // UPDATE
        $data = json_decode(file_get_contents("php://input"), true);
        if(!empty($data['id'])) {
            $stmt = $conn->prepare("UPDATE appointments SET name=?, phone=?, appointment_date=?, doctor=?, message=? WHERE id=?");
            $stmt->bind_param("sssssi", $data['name'], $data['phone'], $data['date'], $data['doctor'], $data['message'], $data['id']);
            if($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Programare actualizată!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Eroare la actualizare."]);
            }
        }
        break;

    case 'DELETE': // DELETE
        $data = json_decode(file_get_contents("php://input"), true);
        if(!empty($data['id'])) {
            $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?");
            $stmt->bind_param("i", $data['id']);
            if($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Programare ștearsă!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Eroare la ștergere."]);
            }
        }
        break;
}
$conn->close();
?>