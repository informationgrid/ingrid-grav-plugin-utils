<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\SpatialRepresentation;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\DataQuality\Quality\Quality;

class Vector
{
    public ?string                    $topology;
    public ?string                    $geometry_type;
    public ?int                       $number;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $vector = new self();
            $vector->topology = ElasticsearchHelper::getValue($entry, 'topology');
            $vector->geometry_type = ElasticsearchHelper::getValue($entry, 'geometry_type');
            $vector->number = ElasticsearchHelper::getValue($entry, 'number');
            return $vector;
        }
        return null;
    }
}