<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation\Grid;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation\Vector;

class SpatialRepresentation
{
    public ?array                     $types;
    /** @var Vector[] $vector */
    public ?array                    $vector;
    /** @var Grid[] $grid */
    public ?array                     $grid;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $spatial_representation = new self();
            $spatial_representation->types = ElasticsearchHelper::getValueArray($entry, 'types');
            $spatial_representation->vector = Vector::parse(ElasticsearchHelper::getValueArray($entry, 'vector'));
            $spatial_representation->grid = Grid::parse(ElasticsearchHelper::getValueArray($entry, 'grid'));
            return $spatial_representation;
        }
        return null;
    }
}