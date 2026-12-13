<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use SplFileInfo;

class CodebaseContextService
{
    public function relevantContext(string $query): array
    {
        $terms = collect(preg_split('/[^a-zA-Z0-9_\\\\-]+/', Str::lower($query)))
            ->filter(fn (string $term): bool => strlen($term) > 2)
            ->unique()
            ->values();

        if ($terms->isEmpty()) {
            return [];
        }

        return collect($this->files())
            ->map(function (SplFileInfo $file) use ($terms): ?array {
                $relativePath = str_replace('\\', '/', Str::after($file->getPathname(), base_path(DIRECTORY_SEPARATOR)));
                $contents = File::get($file->getPathname());
                $haystack = Str::lower($relativePath."\n".$contents);
                $score = $terms->sum(fn (string $term): int => substr_count($haystack, $term));

                if ($score === 0) {
                    return null;
                }

                return [
                    'path' => $relativePath,
                    'score' => $score,
                    'snippet' => Str::limit($contents, (int) config('ai.chunk_size', 1500), "\n..."),
                ];
            })
            ->filter()
            ->sortByDesc('score')
            ->take((int) config('ai.context_chunks', 5))
            ->values()
            ->all();
    }

    private function files(): array
    {
        return collect(config('ai.index_paths', []))
            ->flatMap(function (string $path): array {
                $absolutePath = base_path($path);

                if (! File::exists($absolutePath)) {
                    return [];
                }

                return File::isDirectory($absolutePath)
                    ? File::allFiles($absolutePath)
                    : [new SplFileInfo($absolutePath)];
            })
            ->filter(fn (SplFileInfo $file): bool => $this->isAllowed($file))
            ->values()
            ->all();
    }

    private function isAllowed(SplFileInfo $file): bool
    {
        $name = $file->getFilename();

        return collect(config('ai.index_extensions', []))
            ->contains(fn (string $extension): bool => Str::endsWith($name, '.'.$extension));
    }
}
