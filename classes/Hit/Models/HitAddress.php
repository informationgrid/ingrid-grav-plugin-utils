<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models;

use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\CharacterSet;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\CodelistReference;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\ConformanceResult;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\License\License;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Lineage;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Project;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Publication;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Service;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Spatial;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialResolutionScale;

class HitAddress extends Hit
{

    public ?string                          $document_type;
    /** @var License[] $licenses */
    public ?string                          $parent_identifier;
    /** @var CrossReference[] $cross_references */
    public ?array                           $cross_references;
    public ?string                          $first_name;
    public ?string                          $last_name;

    public function __construct(string $id)
    {
        parent::__construct($id);
    }
}