<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\TrackRepository;

header('Content-Type: application/json; charset=utf-8');

const JSON_FLAGS = JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT;

try {
    $repo = new TrackRepository(__DIR__ . '/../data/tracks.json');
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Помилка завантаження даних'], JSON_FLAGS);
    exit;
}

$genre = $_GET['genre'] ?? null;

if ($genre === null || $genre === '') {
    echo json_encode([
        'project' => 'Shelter of Music API',
        'genres'  => $repo->getGenres(),
        'hint'    => 'Додайте ?genre=LO-FI',
    ], JSON_FLAGS);
    exit;
}

$tracks = $repo->getTracksByGenre($genre);

if ($tracks === null) {
    http_response_code(404);
    echo json_encode([
        'error'  => "Жанр «{$genre}» не знайдено",
        'genre'  => null,
        'tracks' => [],
    ], JSON_FLAGS);
    exit;
}

echo json_encode([
    'genre'  => $genre,
    'count'  => count($tracks),
    'tracks' => $tracks,
], JSON_FLAGS);