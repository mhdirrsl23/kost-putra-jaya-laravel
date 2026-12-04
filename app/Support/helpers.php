<?php

use Illuminate\Support\Carbon;

if (! function_exists('tanggal_id')) {
    function tanggal_id($value, string $format = 'd M Y'): string
    {
        if (! $value) {
            return '-';
        }

        return Carbon::parse($value)->locale('id')->translatedFormat($format);
    }
}

if (! function_exists('rupiah')) {
    function rupiah($value): string
    {
        return 'Rp '.number_format((float) $value, 0, ',', '.');
    }
}

if (! function_exists('room_image')) {
    function room_image(?string $path): string
    {
        if (! $path || $path === 'default_room.jpg') {
            return asset('images/default_room.jpg');
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}

if (! function_exists('default_inventory')) {
    function default_inventory(): array
    {
        return [
            ['name' => 'Kasur Standard', 'cond' => 'Baik'],
            ['name' => 'Lemari Pakaian', 'cond' => 'Baik'],
        ];
    }
}

if (! function_exists('daftar_inventaris')) {
    function daftar_inventaris($kamar): array
    {
        if ($kamar && $kamar->relationLoaded('inventaris') && $kamar->inventaris->isNotEmpty()) {
            return $kamar->inventaris->map(fn ($item) => [
                'name' => $item->nama_barang,
                'cond' => $item->kondisi,
            ])->all();
        }

        return default_inventory();
    }
}
