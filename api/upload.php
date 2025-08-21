<?php
require 's3.php';

header('Content-Type: application/json');

// Проверка загрузки файла
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['error' => 'Файл не был загружен или возникла ошибка.']);
    exit;
}

// Получаем настройки
$client = getS3Client();
$bucket = $_ENV['S3_BUCKET'];
$cdnPrefix = rtrim($_ENV['CDN_PREFIX'], '/');

// Обработка файла
$tmpFile = $_FILES['file']['tmp_name'];
$originalName = basename($_FILES['file']['name']);

// Безопасное имя файла
// $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
$filename =  $originalName;

try {
    // Загрузка файла в S3
    $client->putObject([
        'Bucket'     => $bucket,
        'Key'        => $filename,
        'SourceFile' => $tmpFile,
        'ACL'        => 'public-read',
    ]);

    // Ссылка через CDN
    $url = "{$cdnPrefix}/{$filename}";

    echo json_encode(['url' => $url]);
} catch (Exception $e) {
    echo json_encode(['error' => 'Ошибка при загрузке: ' . $e->getMessage()]);
}