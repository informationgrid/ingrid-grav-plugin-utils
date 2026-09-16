<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models;

use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\CharacterSet;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\DataQuality;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\Lineage;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\Spatial;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\SpatialRepresentation;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\SpatialResolutionScale;

class HitInGrid extends Hit
{

    public ?string                          $alternate_title;

    public ?array                           $licenses; // LicenseInGrid[]
    public ?string                          $parent_identifier;
    public ?string                          $datasource_identifier;
    public ?array                           $spatial_representation; // SpatialRepresentationInGrid[]
    public ?SpatialResolutionScale          $spatial_resolution_scale;
    public ?array                           $cross_references; // CrossReferenceInGrid[]
    public ?Lineage                         $lineage;
    public ?array                           $process_step_description;
    public ?array                           $symbol_catalogue; // SymbolCatalogueInGrid[]
    public ?array                           $codelist_references; // CodelistReferenceInGrid[]
    public ?array                           $attribute_descriptions;
    public ?Spatial                         $spatial;
    public ?string                          $specific_usage;
    public ?string                          $purpose;
    public ?array                           $conformance_result; // ConformanceResultInGrid
    public ?string                          $order_info;
    public ?DataQuality                     $data_quality;
    public ?CharacterSet                    $character_set;
    public ?string                          $service;

    public function __construct(string $id)
    {
        parent::__construct($id);
    }
}