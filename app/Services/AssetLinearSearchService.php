<?php

namespace App\Services;

use Illuminate\Support\Collection;

class AssetLinearSearchService
{
    /**
     * Linear Search: memeriksa setiap record secara berurutan sampai cocok.
     * Data tidak harus diurutkan terlebih dahulu.
     */
    public function search(Collection $assets, string $keyword): Collection
    {
        $keyword = mb_strtolower(trim($keyword));

        if ($keyword === '') {
            return $assets;
        }

        $matches = collect();

        foreach ($assets as $asset) {
            $fields = [
                $asset->code ?? '',
                $asset->name ?? '',
                $asset->category?->name ?? '',
                $asset->location?->name ?? '',
                $asset->condition ?? '',
            ];

            foreach ($fields as $field) {
                if (str_contains(mb_strtolower((string) $field), $keyword)) {
                    $matches->push($asset);
                    break;
                }
            }
        }

        return $matches;
    }
}
