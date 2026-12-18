<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models;

use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\CharacterSet;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Lineage;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Spatial;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialResolutionScale;

class HitDCAT extends Hit
{

    public ?string                          $landing_page;

    public function __construct(string $id)
    {
        parent::__construct($id);
    }
}