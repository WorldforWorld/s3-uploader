<?php
require 's3.php';

header('Content-Type: application/json');

if ($_FILES['file']) {
    $client = getS3Client();
    $bucket = $_ENV['S3_BUCKET'];
    $file = $_FILES['file']['tmp_name'];
    $name = $_FILES['file']['name'];

    try {
        $client->putObject([
            'Bucket' => $bucket,
            'Key'    => $name,
            'SourceFile' => $file,
            'ACL'    => 'public-read'
        ]);

        $url = $_ENV['S3_ENDPOINT'] . '/' . $bucket . '/' . $name;
        echo json_encode(['url' => $url]);
    } catch (Exception $e) {
        echo json_encode(['message' => 'Ошибка: ' . $e->getMessage()]);
    }
}