<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Parsers;

use Grav\Plugin\ElasticsearchHelper;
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

class HitMetadataParser extends HitParser
{
    public static function parseHits(\stdClass $esHit, string $lang): HitMetadata
    {
        $hit = parent::parseHits($esHit, $lang);

        $hitMetadata = new HitMetadata($hit->id);

        foreach (get_object_vars($hit) as $property => $value) {
            $hitMetadata->$property = $value;
        }

        $hitMetadata->description = self::getSummary($esHit);
        $hitMetadata->metadata->language = ElasticsearchHelper::getValue($esHit, 'language');
        $hitMetadata->temporal = TemporalMetadata::parse(ElasticsearchHelper::getValue($esHit, 'temporal'));
        $hitMetadata->exports = ExportsMetadata::parse(ElasticsearchHelper::getValue($esHit, 'exports'));

        $esHitInGrid = ElasticsearchHelper::getValue($esHit, 'ingrid');

        if (isset($esHitInGrid)) {
            $hitMetadata->alternate_title = ElasticsearchHelper::getValue($esHitInGrid, 'alternate_title');
            $hitMetadata->document_type = ElasticsearchHelper::getValue($esHitInGrid, 'document_type');
            $hitMetadata->licenses = Licenses::parse(ElasticsearchHelper::getValueArray($esHitInGrid, 'licenses'));
            $hitMetadata->parent_identifier = ElasticsearchHelper::getValue($esHitInGrid, 'parent_identifier');
            $hitMetadata->datasource_identifier = ElasticsearchHelper::getValue($esHitInGrid, 'datasource_identifier');
            $hitMetadata->spatial_representation = SpatialRepresentation::parse(ElasticsearchHelper::getValue($esHitInGrid, 'spatial_representation')) ?? null;
            $hitMetadata->spatial_resolution_scale = SpatialResolutionScale::parse(ElasticsearchHelper::getValue($esHitInGrid, 'spatial_resolution_scale'));
            $hitMetadata->cross_references = CrossReference::parse(ElasticsearchHelper::getValueArray($esHitInGrid, 'cross_references'));
            $hitMetadata->lineage = Lineage::parse(ElasticsearchHelper::getValue($esHitInGrid, 'lineage'));
            $hitMetadata->process_step_description = ElasticsearchHelper::getValueArray($esHitInGrid, 'process_step_description');
            $hitMetadata->symbol_catalogue = SymbolCatalogue::parse(ElasticsearchHelper::getValueArray($esHitInGrid, 'symbol_catalogue'));
            $hitMetadata->codelist_references = CodelistReference::parse(ElasticsearchHelper::getValueArray($esHitInGrid, 'codelist_reference'));
            $hitMetadata->attribute_descriptions = ElasticsearchHelper::getValueArray($esHitInGrid, 'attribute_description');
            $hitMetadata->spatial = Spatial::parse(ElasticsearchHelper::getValue($esHitInGrid, 'spatial'));
            $hitMetadata->specific_usage = ElasticsearchHelper::getValue($esHitInGrid, 'specific_usage');
            $hitMetadata->purpose = ElasticsearchHelper::getValue($esHitInGrid, 'purpose');
            $hitMetadata->conformance_result = ConformanceResult::parse(ElasticsearchHelper::getValueArray($esHitInGrid, 'conformance_result'));
            $hitMetadata->order_info = ElasticsearchHelper::getValue($esHitInGrid, 'order_info');
            $hitMetadata->data_quality = DataQuality::parse(ElasticsearchHelper::getValue($esHitInGrid, 'data_quality'));
            $hitMetadata->character_set = ElasticsearchHelper::getValue($esHitInGrid, 'character_set');
            $hitMetadata->character_set_ref_uri = ElasticsearchHelper::getValue($esHitInGrid, 'character_set_ref_uri');
            $hitMetadata->service = Service::parse(ElasticsearchHelper::getValue($esHitInGrid, 'service'));
            $hitMetadata->publication = Publication::parse(ElasticsearchHelper::getValue($esHitInGrid, 'publication'));
            $hitMetadata->project = Project::parse(ElasticsearchHelper::getValue($esHitInGrid, 'project'));
        }
        return $hitMetadata;
    }

    private static function getSummary(\stdClass $esHit): ?string
    {
        $summary = ElasticsearchHelper::getValue($esHit, 'description');
        if (!empty($summary)) {
            $doc = new \DomDocument();
            $summary = \mb_convert_encoding($summary, 'HTML-ENTITIES', 'UTF-8');
            libxml_use_internal_errors(true);
            $doc->loadHTML($summary,  LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            foreach (libxml_get_errors() as $error) {
                DebugHelper::error('Error on load HTML: ' . $error->code . ':' . $error->message);
            }
            libxml_clear_errors();
            $summary = $doc->saveHTML();
            while(str_starts_with($summary, '<p>')) {
                $replace = '';
                $find = '<p>';
                $summary = preg_replace("@$find@", $replace, $summary, 1);
                $find = '</p>';
                $summary = preg_replace(strrev("@$find@"), strrev($replace), strrev($summary), 1);
                $summary = strrev($summary);
            }
        }
        return $summary;
    }
}
