<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation\Grid;

use Grav\Plugin\ElasticsearchHelper;

class Rectified
{
    public ?bool $check_point_availability;
    public ?string $check_point_description;
    public ?string $corner_points;
    public ?string $point_in_pixel;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $rectified = new self();
            $rectified->check_point_availability = ElasticsearchHelper::getValue($entry, 'check_point_availability');
            $rectified->check_point_description = ElasticsearchHelper::getValue($entry, 'check_point_description');
            $rectified->corner_points = ElasticsearchHelper::getValue($entry, 'corner_points');
            $rectified->point_in_pixel = ElasticsearchHelper::getValue($entry, 'point_in_pixel');
            return $rectified;
        }
        return null;
    }
}