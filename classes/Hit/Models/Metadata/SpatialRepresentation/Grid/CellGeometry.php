<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation\Grid;

use Grav\Plugin\ElasticsearchHelper;

class CellGeometry {

    public function __construct(
        public ?string $key,
        public ?string $value,
    )
    {
    }

    public static function parse(?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $key = ElasticsearchHelper::getValue($entry, 'key') ?? null;
            $value = ElasticsearchHelper::getValue($entry, 'value') ?? null;
            return new self(
                $key,
                $value,
            );
        }
        return null;
    }
}
