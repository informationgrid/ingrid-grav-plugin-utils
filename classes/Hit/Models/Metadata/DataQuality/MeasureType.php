<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality;

use Grav\Plugin\ElasticsearchHelper;

class MeasureType {

    public ?string $key;
    public ?string $value;

    public function __construct(
    )
    {
    }

    public static function parse(?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $measure_type = new self();
                $measure_type->key = ElasticsearchHelper::getValue($entry, 'key') ?? null;
                $measure_type->value = ElasticsearchHelper::getValue($entry, 'value') ?? null;
                $array[] = $measure_type;
            }
        }
        return $array;
    }
}
