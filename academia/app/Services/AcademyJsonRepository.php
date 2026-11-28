<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class AcademyJsonRepository
{
    private const COLLECTIONS = [
        'professores',
        'planos',
        'modalidades',
        'aulas',
        'agendamentos',
    ];

    public function all(string $collection): array
    {
        $this->ensureCollection($collection);

        $contents = Storage::disk('local')->get($this->path($collection));
        $records = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);

        return is_array($records) ? $records : [];
    }

    public function find(string $collection, int $id): ?array
    {
        foreach ($this->all($collection) as $record) {
            if ((int) $record['id'] === $id) {
                return $record;
            }
        }

        return null;
    }

    public function create(string $collection, array $attributes): array
    {
        $records = $this->all($collection);
        $attributes['id'] = $this->nextId($records);
        $attributes['created_at'] = now()->toIso8601String();
        $attributes['updated_at'] = now()->toIso8601String();
        $records[] = $attributes;
        $this->write($collection, $records);

        return $attributes;
    }

    public function update(string $collection, int $id, array $attributes): ?array
    {
        $records = $this->all($collection);

        foreach ($records as $index => $record) {
            if ((int) $record['id'] !== $id) {
                continue;
            }

            $records[$index] = array_merge($record, $attributes, [
                'id' => $id,
                'updated_at' => now()->toIso8601String(),
            ]);
            $this->write($collection, $records);

            return $records[$index];
        }

        return null;
    }

    public function delete(string $collection, int $id): bool
    {
        $records = $this->all($collection);
        $filtered = array_values(array_filter(
            $records,
            fn (array $record): bool => (int) $record['id'] !== $id,
        ));

        if (count($records) === count($filtered)) {
            return false;
        }

        $this->write($collection, $filtered);

        return true;
    }

    public function where(string $collection, callable $filter): array
    {
        return array_values(array_filter($this->all($collection), $filter));
    }

    public function reset(): void
    {
        foreach (self::COLLECTIONS as $collection) {
            Storage::disk('local')->delete($this->path($collection));
        }
    }

    private function write(string $collection, array $records): void
    {
        $path = Storage::disk('local')->path($this->path($collection));
        File::ensureDirectoryExists(dirname($path));
        file_put_contents(
            $path,
            json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            LOCK_EX,
        );
    }

    private function ensureCollection(string $collection): void
    {
        if (! in_array($collection, self::COLLECTIONS, true)) {
            throw new InvalidArgumentException("Coleção JSON inválida: {$collection}");
        }

        $disk = Storage::disk('local');
        $path = $this->path($collection);

        if ($disk->exists($path)) {
            return;
        }

        $source = resource_path("data/academy/{$collection}.json");
        File::ensureDirectoryExists(dirname($disk->path($path)));
        $disk->put($path, File::get($source));
    }

    private function path(string $collection): string
    {
        return "academy/{$collection}.json";
    }

    private function nextId(array $records): int
    {
        return empty($records)
            ? 1
            : max(array_map(fn (array $record): int => (int) $record['id'], $records)) + 1;
    }
}
