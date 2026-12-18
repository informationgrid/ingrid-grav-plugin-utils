<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Spatial\VerticalExtent;

use Grav\Plugin\ElasticsearchHelper;

class VDatum {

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
