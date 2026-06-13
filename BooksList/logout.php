<?php
session_start();
// Uništavamo sve podatke sesije
session_unset();
session_destroy();

// Vraćamo korisnika na početnu stranicu (index.php) ili formu za prijavu
header("Location: index.php");
exit();
?>