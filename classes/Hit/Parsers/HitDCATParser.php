<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Parsers;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitDCAT;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitMetadata;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\CharacterSet;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\CodelistReference;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\ConformanceResult;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\CrossReference;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\DataQuality;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\ExportsMetadata;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Lineage;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Spatial;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialRepresentation;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SpatialResolutionScale;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\SymbolCatalogue;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\TemporalMetadata;

class HitDCATParser extends HitParser
{
    public static function parseHits(\stdClass $esHit, string $lang): HitMetadata
    {
        $hit = parent::parseHits($esHit, $lang);

        $hitDCAT = new HitDCAT($hit->id);

        foreach (get_object_vars($hit) as $property => $value) {
            $hitDCAT->$property = $value;
        }

        $hitDCAT->description = self::getSummary($esHit);
        $hitDCAT->exports = ExportsMetadata::parse(ElasticsearchHelper::getValue($esHit, 'exports'));

        $esHitDCAT = ElasticsearchHelper::getValue($esHit, 'dcat');

        if (isset($esHitDCAT)) {
            $hitDCAT->landing_page = ElasticsearchHelper::getValue($esHitDCAT, 'landing_page');
        }
        return $hitDCAT;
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
