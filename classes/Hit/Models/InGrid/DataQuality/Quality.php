<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\DataQuality;

use Grav\Plugin\ElasticsearchHelper;

class Quality
{
    public ?string                      $type;
    public ?array                       $measure_type;
    public ?float                       $value;
    public ?string                      $parameter;

    public function __construct(
    )
    {
    }

    public static function parse(?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $quality = new self();
                $quality->type = ElasticsearchHelper::getValue($entry, 'type') ?? null;
                $quality->measure_type = MeasureType::parse(ElasticsearchHelper::getValueArray($entry, 'measure_type')) ?? null;
                $quality->value = ElasticsearchHelper::getValue($entry, 'value') ?? null;
                $array[] = $quality;
            }
        }
        return $array;
    }
}

