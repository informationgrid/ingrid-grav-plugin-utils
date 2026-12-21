<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Parsers;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitAddress;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitMetadata;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\CodelistReference;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\ConformanceResult;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\CrossReference;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\ExportsMetadata;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Licenses;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Lineage;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Project;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Publication;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Service;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Spatial;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialResolutionScale;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SymbolCatalogue;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\TemporalMetadata;

class HitAddressParser extends HitParser
{
    public static function parseHits(\stdClass $esHit, string $lang): HitAddress
    {
        $hit = parent::parseHits($esHit, $lang);

        $hitAddress = new HitAddress($hit->id);

        foreach (get_object_vars($hit) as $property => $value) {
            $hitAddress->$property = $value;
        }

        $esHitInGrid = ElasticsearchHelper::getValue($esHit, 'address');

        if (isset($esHitInGrid)) {
            $hitAddress->alternate_title = ElasticsearchHelper::getValue($esHitInGrid, 'alternate_title');
            $hitAddress->document_type = ElasticsearchHelper::getValue($esHitInGrid, 'document_type');
            $hitAddress->parent_identifier = ElasticsearchHelper::getValue($esHitInGrid, 'parent_identifier');
            $hitAddress->cross_references = CrossReference::parse(ElasticsearchHelper::getValueArray($esHitInGrid, 'cross_references'));
            $hitAddress->first_name = ElasticsearchHelper::getValue($esHitInGrid, 'first_name');
            $hitAddress->last_name = ElasticsearchHelper::getValue($esHitInGrid, 'last_name');
        }
        return $hitAddress;
    }

}
