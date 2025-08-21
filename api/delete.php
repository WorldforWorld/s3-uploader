<?php
require 's3.php';

header('Content-Type: application/json');

if (isset($_POST['filename'])) {
    $client = getS3Client();
    $bucket = $_ENV['S3_BUCKET'];

    try {
        $client->deleteObject([
            'Bucket' => $bucket,
            'Key'    => $_POST['filename']
        ]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['error' => 'Ошибка удаления: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Не указано имя файла.']);
}