<?php
require 's3.php';

if (isset($_POST['filename'])) {
    $client = getS3Client();
    $bucket = $_ENV['S3_BUCKET'];

    try {
        $client->deleteObject([
            'Bucket' => $bucket,
            'Key'    => $_POST['filename']
        ]);
        echo "Deleted successfully!";
    } catch (Exception $e) {
        echo "Delete error: " . $e->getMessage();
    }
}