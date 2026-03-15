<?php

namespace App\Application\File\Support;

use App\Models\Department;
use InvalidArgumentException;

class FileableTypeResolver
{
    private const MAP = [
        'department' => Department::class,
    ];

    public function resolve(string $fileableType): string
    {
        if (! isset(self::MAP[$fileableType])) {
            throw new InvalidArgumentException("Tipo fileable no soportado: {$fileableType}");
        }

        return self::MAP[$fileableType];
    }

    public static function allowedTypes(): array
    {
        return array_keys(self::MAP);
    }
}
