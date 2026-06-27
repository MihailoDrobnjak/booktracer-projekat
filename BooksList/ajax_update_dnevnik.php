<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['korisnik_id'])) exit();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akcija = $_POST['akcija'];

    if ($akcija === 'admin_delete_user' && $_SESSION['uloga'] === 'admin') {
        $del_id = intval($_POST['id']);
        $stmt = $conn->prepare("DELETE FROM korisnici WHERE id = ?");
        $stmt->bind_param("i", $del_id);
        if ($stmt->execute()) echo "uspjesno";
        exit();
    }

    $evidencija_id = intval($_POST['evidencija_id']);
    $korisnik_id = $_SESSION['korisnik_id'];

    if ($akcija === 'update_status') {
        $novi_status = $_POST['status'];
        $stmt = $conn->prepare("UPDATE evidencija_citanja SET status = ? WHERE id = ? AND korisnik_id = ?");
        $stmt->bind_param("sii", $novi_status, $evidencija_id, $korisnik_id);
        if ($stmt->execute()) echo "uspjesno";
    }
    elseif ($akcija === 'delete') {
        $stmt = $conn->prepare("DELETE FROM evidencija_citanja WHERE id = ? AND korisnik_id = ?");
        $stmt->bind_param("ii", $evidencija_id, $korisnik_id);
        if ($stmt->execute()) echo "uspjesno";
    }
    elseif ($akcija === 'update_review') {
        $ocjena = intval($_POST['ocjena']);
        $komentar = $_POST['komentar'];
        $stmt = $conn->prepare("UPDATE evidencija_citanja SET ocjena = ?, komentar = ? WHERE id = ? AND korisnik_id = ?");
        $stmt->bind_param("isii", $ocjena, $komentar, $evidencija_id, $korisnik_id);
        if ($stmt->execute()) echo "uspjesno";
    }
}
?>