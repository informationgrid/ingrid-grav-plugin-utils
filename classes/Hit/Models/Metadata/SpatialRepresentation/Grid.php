<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality\Quality\Quality;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation\Grid\Axis;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation\Grid\Rectified;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation\Grid\Referenced;

class Grid
{
    /** @var Axis[] $axes */
    public ?array                     $axes;
    public ?bool                      $available_parameters;
    public ?int                       $number_dimensions;
    public ?string                    $cell_geometry;
    public ?string                    $cell_geometry_ref_uri;
    public ?Rectified                 $rectified;
    public ?Referenced                $referenced;

    public function __construct()
    {
    }

    public static function parse (?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $grid = new self();
                $grid->axes = Axis::parse(ElasticsearchHelper::getValueArray($entry, 'axes'));
                $grid->available_parameters = ElasticsearchHelper::getValue($entry, 'available_parameters');
                $grid->number_dimensions = ElasticsearchHelper::getValue($entry, 'number_dimensions');
                $grid->cell_geometry = ElasticsearchHelper::getValue($entry, 'cell_geometry');
                $grid->cell_geometry_ref_uri = ElasticsearchHelper::getValue($entry, 'cell_geometry_ref_uri');
                $grid->rectified = Rectified::parse(ElasticsearchHelper::getValue($entry, 'rectified'));
                $grid->referenced = Referenced::parse(ElasticsearchHelper::getValue($entry, 'referenced'));
                $array[] = $grid;
            }
        }
        return $array;
    }
}