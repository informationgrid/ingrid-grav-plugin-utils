<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core\Temporal;

use Grav\Plugin\ElasticsearchHelper;

class DateRange {

    public ?string $gte;
    public ?string $lte;

    public function __construct(
    )
    {
    }

    public static function parse(?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $data_range = new self();
            $data_range->gte = ElasticsearchHelper::getValue($entry, 'gte') ?? null;
            $data_range->lte = ElasticsearchHelper::getValue($entry, 'lte') ?? null;
            return $data_range;
        }
        return null;
    }
}
