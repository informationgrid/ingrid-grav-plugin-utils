<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core\Temporal;

use Grav\Plugin\ElasticsearchHelper;

class DataTemporal {

    public function __construct(
        public ?string $date,
        public ?DateRange $date_range,
        public ?string $date_text,
        public ?string $date_type,
    )
    {
    }

    public static function parse(?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $array[] = new self(
                    date: ElasticsearchHelper::getValue($entry, 'date') ?? null,
                    date_range: DateRange::parse(ElasticsearchHelper::getValue($entry, 'date_range')) ?? null,
                    date_text: ElasticsearchHelper::getValue($entry, 'date_text') ?? null,
                    date_type: ElasticsearchHelper::getValue($entry, 'date_type') ?? null,
                );
            }
        }
        return $array;
    }
}
