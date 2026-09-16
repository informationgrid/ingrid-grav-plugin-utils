<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\InGrid;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\DataQuality\PositionAccuracy;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\DataQuality\Quality;

class DataQuality
{
    public ?float                       $completeness_omission;
    public ?PositionAccuracy            $position_accuracy;
    public ?array                       $qualities; // Quality

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $data_quality = new self();
            $data_quality->completeness_omission = ElasticsearchHelper::getValue($entry, 'completeness_omission');
            $data_quality->position_accuracy = PositionAccuracy::parse(ElasticsearchHelper::getValue($entry, 'specification'));
            $data_quality->qualities = Quality::parse(ElasticsearchHelper::getValueArray($entry, 'qualities'));
            return $data_quality;
        }
        return null;
    }
}