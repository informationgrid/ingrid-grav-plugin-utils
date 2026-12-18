<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality;

use Grav\Plugin\ElasticsearchHelper;

class PositionAccuracy
{
    public ?float $horizontal;
    public ?float $vertical;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $position_accuracy = new self();
            $position_accuracy->horizontal = ElasticsearchHelper::getValue($entry, 'horizontal') ?? null;
            $position_accuracy->vertical = ElasticsearchHelper::getValue($entry, 'vertical') ?? null;
            return $position_accuracy;
        }
        return null;
    }
}