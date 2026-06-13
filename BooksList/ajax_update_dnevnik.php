<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['korisnik_id'])) {
    echo "greska: Niste prijavljeni.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akcija = $_POST['akcija'];
    $evidencija_id = intval($_POST['evidencija_id']);
    $korisnik_id = $_SESSION['korisnik_id'];

    if ($akcija === 'update_status') {
        $novi_status = $_POST['status'];

        $stmt = $conn->prepare("UPDATE evidencija_citanja SET status = ? WHERE id = ? AND korisnik_id = ?");
        $stmt->bind_param("sii", $novi_status, $evidencija_id, $korisnik_id);

        if ($stmt->execute()) {
            echo "uspjesno";
        } else {
            echo "greska";
        }
        $stmt->close();
    }

    elseif ($akcija === 'delete') {
        $stmt = $conn->prepare("DELETE FROM evidencija_citanja WHERE id = ? AND korisnik_id = ?");
        $stmt->bind_param("ii", $evidencija_id, $korisnik_id);

        if ($stmt->execute()) {
            echo "uspjesno";
        } else {
            echo "greska";
        }
        $stmt->close();
    }
}
?>