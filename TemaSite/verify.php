<?php
$conn = new mysqli("localhost", "root", "", "vetcare");

if (isset($_GET['token'])) {
    $token = $conn->real_escape_string($_GET['token']);
    
    // cauta utilizatorul care are acest token și este încă inactiv 
    $result = $conn->query("SELECT id FROM users WHERE token = '$token' AND is_active = 0");
    
    if ($result->num_rows > 0) {
        // Schimbăm statusul în activat
        $conn->query("UPDATE users SET is_active = 1 WHERE token = '$token'");
        echo "<div style='text-align:center; margin-top:80px; font-family:sans-serif;'>";
        echo "<h1 style='color:#28a745;'>Cont activat cu succes! 🎉</h1>";
        echo "<p style='color:#555;'>Acum ești validat în baza de date MySQL.</p>";
        echo "<p><a href='login.html' style='display:inline-block; padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px; margin-top:15px;'>Mergi la pagină</a></p>";
        echo "</div>";
    } else {
        echo "<div style='text-align:center; margin-top:80px; font-family:sans-serif; color:#dc3545;'>";
        echo "<h1>Cod de validare invalid sau contul a fost deja activat!</h1>";
        echo "</div>";
    }
} else {
    echo "Lipsă token de activare.";
}
$conn->close();
?>