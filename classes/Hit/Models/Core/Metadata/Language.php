<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core\Metadata;

class Language {

    public function __construct(
        public ?string $key,
        public ?string $value,
    )
    {
    }

    public static function parse(array|string|null $entry): self|null
    {
        if (isset($entry)) {
            $key = $entry['key'] ?? null;
            $value = $entry['value'] ?? null;
            return new self(
                $key,
                $value,
            );
        }
        return null;
    }
}
