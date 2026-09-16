<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\InGrid;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\SpatialRepresentation\Grid;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\SpatialRepresentation\Vector;

class SpatialRepresentation
{
    public ?string                    $type;
    public ?Vector                    $vector;
    public ?Grid                      $grid;

    public function __construct()
    {
    }

    public static function parse (?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $spatial_representation = new self();
                $spatial_representation->type = ElasticsearchHelper::getValue($entry, 'type');
                $spatial_representation->vector = Vector::parse(ElasticsearchHelper::getValue($entry, 'vector'));
                $spatial_representation->grid = ElasticsearchHelper::getValue($entry, 'grid');
                $array[] = $spatial_representation;
            }
        }
        return $array;
    }
}