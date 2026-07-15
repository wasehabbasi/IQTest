<?php
// api/weather.php — Step 3: Public API Integration (OpenWeather)
// Usage: GET /api/weather.php?city=Rawalpindi

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$apiKey = 'YOUR_OPENWEATHER_API_KEY'; // get a free key at https://openweathermap.org/api
$city = isset($_GET['city']) ? $_GET['city'] : 'Rawalpindi';

$url = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($city)
     . "&appid=$apiKey&units=metric";

$response = @file_get_contents($url);

if ($response === false) {
    http_response_code(502);
    echo json_encode(['error' => 'Could not reach weather service']);
    exit;
}

$data = json_decode($response, true);

if (!isset($data['main'])) {
    http_response_code(404);
    echo json_encode(['error' => $data['message'] ?? 'City not found']);
    exit;
}

echo json_encode([
    'city' => $data['name'],
    'temperature' => $data['main']['temp'],
    'feels_like' => $data['main']['feels_like'],
    'condition' => $data['weather'][0]['description'],
    'humidity' => $data['main']['humidity'],
]);
