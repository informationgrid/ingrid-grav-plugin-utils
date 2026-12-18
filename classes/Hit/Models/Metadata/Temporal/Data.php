<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Temporal;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Temporal\Data\DateRange;

class Data
{
    public ?string $type;
    public ?string $date;
    public ?DateRange $date_range;
    public ?string $interval_from;
    public ?string $interval_to;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $data = new self();
            $data->type = ElasticsearchHelper::getValue($entry, 'type');
            $data->date = ElasticsearchHelper::getValue($entry, 'date');
            $data->date_range = DateRange::parse(ElasticsearchHelper::getValue($entry, 'date_range'));
            $data->interval_from = ElasticsearchHelper::getValue($entry, 'interval_from');
            $data->interval_to = ElasticsearchHelper::getValue($entry, 'interval_to');
            return $data;
        }
        return null;
    }
}