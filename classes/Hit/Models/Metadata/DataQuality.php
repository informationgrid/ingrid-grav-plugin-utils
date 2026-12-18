<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality\PositionAccuracy;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality\Quality;

class DataQuality
{
    public ?float                       $completeness_omission;
    public ?PositionAccuracy            $position_accuracy;
    /** @var Quality[] $qualities */
    public ?array                       $qualities;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $data_quality = new self();
            $data_quality->completeness_omission = ElasticsearchHelper::getValue($entry, 'completeness_omission');
            $data_quality->position_accuracy = PositionAccuracy::parse(ElasticsearchHelper::getValue($entry, 'positional_accuracy'));
            $data_quality->qualities = Quality::parse(ElasticsearchHelper::getValueArray($entry, 'qualities'));
            return $data_quality;
        }
        return null;
    }
}