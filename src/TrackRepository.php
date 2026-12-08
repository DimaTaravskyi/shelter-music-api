<?php

declare(strict_types=1);

namespace App;

final class TrackRepository
{
    /** @var array<string, list<array{name: string, author: string, file: string}>> */
    private array $data;

    public function __construct(string $filePath)
    {
        if (!is_file($filePath)) {
            throw new \RuntimeException("Файл даних не знайдено: {$filePath}");
        }

        $json = file_get_contents($filePath);
        if ($json === false) {
            throw new \RuntimeException("Не вдалося прочитати файл: {$filePath}");
        }

        $this->data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }

    /** @return list<string> */
    public function getGenres(): array
    {
        return array_keys($this->data);
    }

    /** @return list<array{name: string, author: string, file: string}>|null */
    public function getTracksByGenre(string $genre): ?array
    {
        return $this->data[$genre] ?? null;
    }
}