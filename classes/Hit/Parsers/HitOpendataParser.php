<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Parsers;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitOpendata;
use Grav\Plugin\InGridGravUtils\Hit\Models\Opendata\Distributions;
use Grav\Plugin\InGridGravUtils\Hit\Models\Opendata\ExportsOpendata;
use Grav\Plugin\InGridGravUtils\Hit\Models\Opendata\TemporalOpendata;

class HitOpendataParser extends HitParser
{
    public static function parseHits(\stdClass $esHit, string $lang): HitOpendata
    {
        $hit = parent::parseHits($esHit, $lang);

        $hitOpendata = new HitOpendata($hit->id);

        foreach (get_object_vars($hit) as $property => $value) {
            $hitOpendata->$property = $value;
        }

        $hitOpendata->description = self::getSummary($esHit);
        $hitOpendata->metadata->language = ElasticsearchHelper::getValue($esHit, 'language');
        $hitOpendata->temporal = TemporalOpendata::parse(ElasticsearchHelper::getValue($esHit, 'temporal'));
        $hitOpendata->exports = ExportsOpendata::parse(ElasticsearchHelper::getValue($esHit, 'exports'));

        $esHitOpendata = ElasticsearchHelper::getValue($esHit, 'opendata');

        if (isset($esHitOpendata)) {
            $hitOpendata->landing_page = ElasticsearchHelper::getValue($esHitOpendata, 'landing_page');
            $hitOpendata->legal_basis = ElasticsearchHelper::getValue($esHitOpendata, 'legal_basis');
            $hitOpendata->political_geocoding_level_uri = ElasticsearchHelper::getValue($esHitOpendata, 'political_geocoding_level_uri');
            $hitOpendata->quality_process_uri = ElasticsearchHelper::getValue($esHitOpendata, 'quality_process_uri');
            $hitOpendata->distributions = Distributions::parse(ElasticsearchHelper::getValueArray($esHitOpendata, 'distributions'));
        }
        return $hitOpendata;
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
