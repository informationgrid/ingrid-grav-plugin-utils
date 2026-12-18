<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core\Temporal;

use Grav\Plugin\ElasticsearchHelper;

class DataTemporal {
    public ?string $date;
    public ?DateRange $date_range;
    public ?string $date_text;
    public ?string $date_type;

    public function __construct(
    )
    {
    }

    public static function parse(?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $date_temporal = new self();
                $date_temporal->date = ElasticsearchHelper::getValue($entry, 'date') ?? null;
                $date_temporal->date_range = DateRange::parse(ElasticsearchHelper::getValue($entry, 'date_range')) ?? null;
                $date_temporal->date_text = ElasticsearchHelper::getValue($entry, 'date_text') ?? null;
                $date_temporal->date_type = ElasticsearchHelper::getValue($entry, 'date_type') ?? null;
                $array[] = $date_temporal;
            }
        }
        return $array;
    }
}
