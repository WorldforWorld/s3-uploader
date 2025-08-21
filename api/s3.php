<?php
require '../vendor/autoload.php';

use Aws\S3\S3Client;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

function getS3Client() {
    return new Aws\S3\S3Client([
        'version'     => 'latest',
        'region'      => $_ENV['S3_REGION'],
        'endpoint'    => $_ENV['S3_ENDPOINT'],
        'credentials' => [
            'key'    => $_ENV['S3_KEY'],
            'secret' => $_ENV['S3_SECRET'],
        ],
        'use_path_style_endpoint' => true
    ]);
}