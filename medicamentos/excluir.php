<?php
session_start();
require_once '../config/database.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM medicamentos WHERE id = ?");
$stmt->execute([$id]);
header('Location: listar.php');
exit;