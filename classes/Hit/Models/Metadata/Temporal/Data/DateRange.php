<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Temporal\Data;

use Grav\Plugin\ElasticsearchHelper;

class DateRange
{
    public ?string $start;
    public ?string $end;

    public function __construct(
    )
    {
    }

    public static function parse(?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $data_range = new self();
            $data_range->start = ElasticsearchHelper::getValue($entry, 'start') ?? null;
            $data_range->end = ElasticsearchHelper::getValue($entry, 'end') ?? null;
            return $data_range;
        }
        return null;
    }
}