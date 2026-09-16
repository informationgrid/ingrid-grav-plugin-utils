<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Parsers;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitInGrid;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\CharacterSet;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\CodelistReference;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\ConformanceResult;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\CrossReference;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\DataQuality;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\ExportsInGrid;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\Lineage;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\Spatial;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\SpatialRepresentation;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\SpatialResolutionScale;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\SymbolCatalogue;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\TemporalInGrid;

class HitInGridParser extends HitParser
{
    public static function parseHits(\stdClass $esHit, string $lang): HitInGrid
    {
        $hit = parent::parseHits($esHit, $lang);

        $hitInGrid = new HitInGrid($hit->id);

        foreach (get_object_vars($hit) as $property => $value) {
            $hitInGrid->$property = $value;
        }

        $hitInGrid->description = self::getSummary($esHit);
        $hitInGrid->metadata->language = ElasticsearchHelper::getValue($esHit, 'language');
        $hitInGrid->temporal = TemporalInGrid::parse(ElasticsearchHelper::getValue($esHit, 'temporal'));
        $hitInGrid->exports = ExportsInGrid::parse(ElasticsearchHelper::getValue($esHit, 'exports'));

        $esHitInGrid = ElasticsearchHelper::getValue($esHit, 'ingrid');

        if (isset($esHitInGrid)) {
            $hitInGrid->alternate_title = ElasticsearchHelper::getValue($esHitInGrid, 'alternative_title');
            $hitInGrid->parent_identifier = ElasticsearchHelper::getValue($esHitInGrid, 'parent_identifier');
            $hitInGrid->datasource_identifier = ElasticsearchHelper::getValue($esHitInGrid, 'datasource_identifier');
            $hitInGrid->spatial_representation = SpatialRepresentation::parse(ElasticsearchHelper::getValueArray($esHitInGrid, 'spatial_representation')) ?? null;
            $hitInGrid->spatial_resolution_scale = SpatialResolutionScale::parse(ElasticsearchHelper::getValue($esHitInGrid, 'spatial_resolution_scale'));
            $hitInGrid->cross_references = CrossReference::parse(ElasticsearchHelper::getValueArray($esHitInGrid, 'cross_references'));
            $hitInGrid->lineage = Lineage::parse(ElasticsearchHelper::getValue($esHitInGrid, 'lineage'));
            $hitInGrid->process_step_description = ElasticsearchHelper::getValueArray($esHitInGrid, 'process_step_description');
            $hitInGrid->symbol_catalogue = SymbolCatalogue::parse(ElasticsearchHelper::getValueArray($esHitInGrid, 'symbol_catalogue'));
            $hitInGrid->codelist_references = CodelistReference::parse(ElasticsearchHelper::getValueArray($esHitInGrid, 'codelist_reference'));
            $hitInGrid->attribute_descriptions = ElasticsearchHelper::getValueArray($esHitInGrid, 'attribute_description');
            $hitInGrid->spatial = Spatial::parse(ElasticsearchHelper::getValue($esHitInGrid, 'spatial'));
            $hitInGrid->specific_usage = ElasticsearchHelper::getValue($esHitInGrid, 'specific_usage');
            $hitInGrid->purpose = ElasticsearchHelper::getValue($esHitInGrid, 'purpose');
            $hitInGrid->conformance_result = ConformanceResult::parse(ElasticsearchHelper::getValueArray($esHitInGrid, 'conformance_result'));
            $hitInGrid->order_info = ElasticsearchHelper::getValue($esHitInGrid, 'order_info');
            $hitInGrid->data_quality = DataQuality::parse(ElasticsearchHelper::getValue($esHitInGrid, 'data_quality'));
            $hitInGrid->character_set = CharacterSet::parse(ElasticsearchHelper::getValue($esHitInGrid, 'character_set'));
        }
        return $hitInGrid;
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
