<?php
require_once 'connection.php';

$upit = isset($_GET['q']) ? $_GET['q'] : '';
$zanr = isset($_GET['zanr']) ? $_GET['zanr'] : '';

$sql = "SELECT k.id, k.naslov, k.autor, k.godina_izdanja FROM knjige k 
        LEFT JOIN knjiga_zanr kz ON k.id = kz.knjiga_id ";
$params = [];
$types = "";
$where = [];

if ($upit !== '') {
    $where[] = "(k.naslov LIKE ? OR k.autor LIKE ?)";
    $params[] = "%$upit%";
    $params[] = "%$upit%";
    $types .= "ss";
}
if ($zanr !== '') {
    $where[] = "kz.zanr_id = ?";
    $params[] = $zanr;
    $types .= "i";
}

if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " GROUP BY k.id ORDER BY k.id DESC";

$stmt = $conn->prepare($sql);
if ($types !== "") {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$rezultati = $stmt->get_result();

while ($knjiga = $rezultati->fetch_assoc()) {
    echo '<div class="book-card">';
    echo '<div class="book-info">';
    echo '<h4 class="book-title">'.htmlspecialchars($knjiga['naslov']).'</h4>';
    echo '<p class="book-author">'.htmlspecialchars($knjiga['autor']).'</p>';
    echo '<span class="book-year">'.htmlspecialchars($knjiga['godina_izdanja']).'</span>';
    echo '</div>';
    echo '<form action="katalog.php" method="POST">';
    echo '<input type="hidden" name="knjiga_id" value="'.$knjiga['id'].'">';
    echo '<button type="submit" name="dodaj_u_dnevnik" class="btn btn-outline btn-sm" style="width: 100%;">+ Dodaj u dnevnik</button>';
    echo '</form>';
    echo '</div>';
}
?>