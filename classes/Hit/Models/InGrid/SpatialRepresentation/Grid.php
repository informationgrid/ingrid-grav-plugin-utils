<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\SpatialRepresentation;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\DataQuality\Quality\Quality;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\SpatialRepresentation\Grid\Rectified;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\SpatialRepresentation\Grid\Referenced;

class Grid
{
    public ?string                    $axes;
    public ?bool                      $available_parameters;
    public ?int                       $number_dimensions;
    public ?string                    $cell_geometry;
    public ?Rectified                 $rectified;
    public ?Referenced                $referenced;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $vector = new self();
            $vector->axes = ElasticsearchHelper::getValue($entry, 'axes');
            $vector->available_parameters = ElasticsearchHelper::getValue($entry, 'available_parameters');
            $vector->number_dimensions = ElasticsearchHelper::getValue($entry, 'number_dimensions');
            $vector->cell_geometry = ElasticsearchHelper::getValue($entry, 'cell_geometry');
            $vector->rectified = Rectified::parse(ElasticsearchHelper::getValue($entry, 'rectified'));
            $vector->referenced = Referenced::parse(ElasticsearchHelper::getValue($entry, 'referenced'));
            return $vector;
        }
        return null;
    }
}