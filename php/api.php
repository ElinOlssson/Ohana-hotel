<?php
require_once __DIR__ . '/vendor/autoload.php';

use GuzzleHttp\Client;
use Dotenv\Dotenv;

$client = new Client();


$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();


$response = $client->request('POST', 'https://www.yrgopelago.se/centralbank/islandFeatures.php', [
    'form_params' => [
        'user' => 'Elino',
        'api_key' => $_ENV['API_KEY'],
    ]
]);

$data = $response->getBody()->getContents();

echo $data;