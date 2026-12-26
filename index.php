<?php
require 'session_config.php';
require 'connect.php';
require 'blade.php';

$q = trim($_GET['q'] ?? '');
$topic = trim($_GET['topic'] ?? '');

$sql = 'SELECT ResourceID, ModuleID, Title, ResourceType, ResourceURL FROM Resource WHERE 1=1';
$params = [];

if ($q !== '') {
    $sql .= ' AND Title LIKE :q';
    $params[':q'] = '%' . $q . '%';
}
if ($topic !== '') {
    $sql .= ' AND ResourceType = :topic';
    $params[':topic'] = $topic;
}

$sql .= ' ORDER BY ResourceID DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resources = $stmt->fetchAll();

echo $blade->run('index', [
    'resources' => $resources,
    'q' => $q,
    'topic' => $topic,
]);