<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality;

use Grav\Plugin\ElasticsearchHelper;

class Quality
{
    public ?string                      $type;
    public ?string                      $measure_type;
    public ?string                      $measure_type_ref_uri;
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
                $quality->type = ElasticsearchHelper::getValue($entry, 'type');
                $quality->measure_type = ElasticsearchHelper::getValue($entry, 'measure_type');
                $quality->measure_type_ref_uri = ElasticsearchHelper::getValue($entry, 'measure_type_ref_uri');
                $quality->value = ElasticsearchHelper::getValue($entry, 'value');
                $quality->parameter = ElasticsearchHelper::getValue($entry, 'parameter');
                $array[] = $quality;
            }
        }
        return $array;
    }
}

