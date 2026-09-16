<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core\Spatial;

class Geometry {

    public function __construct(
        public ?array $type,
        public ?array $coordinates,
        public ?array $bbox,
    )
    {
    }

    public static function parse(?array $entry): self|null
    {
        if (isset($entry)) {
            $type = $entry['type'] ?? null;
            $coordinates = $entry['coordinates'] ?? null;
            $bbox = $entry['bbox'] ?? null;
            return new self(
                $type,
                $coordinates,
                $bbox,
            );
        }
    }
}
