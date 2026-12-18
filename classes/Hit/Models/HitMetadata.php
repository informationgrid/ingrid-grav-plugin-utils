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

class HitMetadata extends Hit
{

    public ?string                          $alternate_title;
    public ?string                          $document_type;
    /** @var License[] $licenses */
    public ?array                           $licenses;
    public ?string                          $parent_identifier;
    public ?string                          $datasource_identifier;
    public ?SpatialRepresentation           $spatial_representation;
    public ?SpatialResolutionScale          $spatial_resolution_scale;
    /** @var CrossReference[] $cross_references */
    public ?array                           $cross_references;
    public ?Lineage                         $lineage;
    public ?array                           $process_step_description;
    /** @var SymbolCatalogue[] $symbol_catalogue */
    public ?array                           $symbol_catalogue;
    /** @var CodelistReference[] $codelist_references */
    public ?array                           $codelist_references;
    public ?array                           $attribute_descriptions;
    public ?Spatial                         $spatial;
    public ?string                          $specific_usage;
    public ?string                          $purpose;
    /** @var ConformanceResult[] $conformance_result */
    public ?array                           $conformance_result; // ConformanceResultInGrid
    public ?string                          $order_info;
    public ?DataQuality                     $data_quality;
    public ?string                          $character_set;
    public ?string                          $character_set_ref_uri;
    public ?Service                         $service;
    public ?Publication                     $publication;
    public ?Project                         $project;

    public function __construct(string $id)
    {
        parent::__construct($id);
    }
}