<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models;

use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\CharacterSet;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\CodelistReference;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\ConformanceResult;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\License\License;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Lineage;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Publication;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Service;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Spatial;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialResolutionScale;
use Grav\Plugin\InGridGravUtils\Hit\Models\Opendata\Distributions;

class HitOpendata extends Hit
{

    public ?string $legal_basis;
    /** @var Distributions[] $distributions */
    public ?array $distributions;
    public ?string $political_geocoding_level_uri;
    public ?string $quality_process_uri;
    public ?string $landing_page;

    public function __construct(string $id)
    {
        parent::__construct($id);
    }
}