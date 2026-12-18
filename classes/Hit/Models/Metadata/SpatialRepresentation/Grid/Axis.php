<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation\Grid;

use Grav\Plugin\ElasticsearchHelper;

class Axis {

    public ?string $label;
    public ?string $number;
    public ?float $resolution;

    public function __construct(
    )
    {
    }

    public static function parse(?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $axis = new self();
                $axis->label = ElasticsearchHelper::getValue($entry, 'label') ?? null;
                $axis->number = ElasticsearchHelper::getValue($entry, 'number') ?? null;
                $axis->resolution = ElasticsearchHelper::getValue($entry, 'resolution') ?? null;
                $array[] = $axis;
            }
        }
        return $array;
    }
}
