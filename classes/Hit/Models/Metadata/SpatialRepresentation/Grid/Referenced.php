<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation\Grid;

use Grav\Plugin\ElasticsearchHelper;

class Referenced
{
    public ?bool $orientation_parameter_availability;
    public ?bool $control_point_availability;
    public ?string $parameters;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $referenced = new self();
            $referenced->orientation_parameter_availability = ElasticsearchHelper::getValue($entry, 'orientation_parameter_availability');
            $referenced->control_point_availability = ElasticsearchHelper::getValue($entry, 'control_point_availability');
            $referenced->parameters = ElasticsearchHelper::getValue($entry, 'parameters');
            return $referenced;
        }
        return null;
    }
}