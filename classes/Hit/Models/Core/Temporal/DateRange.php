<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core\Temporal;

use Grav\Plugin\ElasticsearchHelper;

class DateRange {

    public function __construct(
        public ?string $gte,
        public ?string $lte,
    )
    {
    }

    public static function parse(?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $gte = ElasticsearchHelper::getValue($entry, 'gte') ?? null;
            $lte = ElasticsearchHelper::getValue($entry, 'lte') ?? null;
            return new self($gte, $lte);
        }
        return null;
    }
}
