<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Transformers;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\GeoHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitOpendata;
use Grav\Plugin\SearchHitOpendata;
use Grav\Plugin\SearchHitOpendataDCAT;
use Grav\Plugin\SearchHitOpendataMetadata;
use Grav\Plugin\SearchHitOpendataSpatial;
use Grav\Plugin\SearchHitOpendataSpatialAdministrative;
use Grav\Plugin\SearchHitOpendataTemporal;

class SearchHitParserOpendata
{

    public static function parseHits(HitOpendata $hitOpendata, string $lang): SearchHitOpendata
    {
        $id = $hitOpendata->id;
        $title = $hitOpendata->title;
        $description = $hitOpendata->description;
        $created = $hitOpendata->metadata->created;
        $legal_basis = $hitOpendata->legal_basis;
        $metadata = self::getMetadata($hitOpendata, $lang);
        $keywords = $hitOpendata->keywords;
        $distributions = $hitOpendata->distributions;
        $political_geocoding_level_uri = $hitOpendata->political_geocoding_level_uri;
        $modified = $hitOpendata->metadata->modified;
        $issued = $hitOpendata->metadata->issued;
        $dcat = self::getDCAT($hitOpendata, $lang);
        $spatial = self::getSpatial($hitOpendata, $lang);
        $parent_id = $hitOpendata->parent_id ?? "";
        $contacts = $hitOpendata->contacts;
        $temporal = self::getTemporal($hitOpendata, $lang);
        $partners = isset($hitOpendata->metadata->partner) ? [$hitOpendata->metadata->partner] : [];
        $dataSourceName = $hitOpendata->metadata->datasource->name;
        $providers = array_map(function ($provider) use ($lang) {
            return CodelistHelper::getCodelistEntryByIdent('111', $provider, $lang);
        },
            isset($hitOpendata->metadata->provider) ? [$hitOpendata->metadata->provider] : []
        );
        return new SearchHitOpendata(
            $id,
            $title,
            $description,
            $created,
            $legal_basis,
            $metadata,
            $keywords,
            $distributions,
            $political_geocoding_level_uri,
            $modified,
            $issued,
            $dcat,
            $spatial,
            $parent_id,
            $contacts,
            $temporal,
            $partners,
            $dataSourceName,
            $providers
        );
    }

    private static function getSummary(\stdClass $hitOpendata): ?string
    {
        $summary = ElasticsearchHelper::getValue($hitOpendata, 'description');
        if (!empty($summary)) {
            $doc = new \DomDocument();
            $summary = \mb_convert_encoding($summary, 'HTML-ENTITIES', 'UTF-8');
            libxml_use_internal_errors(true);
            $doc->loadHTML($summary, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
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

    private static function getContacts(HitOpendata $hitOpendata, string $lang): array
    {
        $array = [];
        if (isset($hitOpendata->contacts)) {
            foreach ($hitOpendata->contacts as $contact) {
                $role = $item->role ?? null;
                $name = $item->name ?? null;
                $street = $item->street ?? null;
                $code = $item->code ?? null;
                $pocode = $item->pocode ?? null;
                $pobox = $item->pobox ?? null;
                $locality = $item->locality ?? null;
                $country = $item->country ?? null;
                $administrative_area = $item->administrative_area ?? null;

                $communications = [];
                $tmpCommunications = $item->communications ?? null;
                if (isset($tmpCommunications)) {
                    foreach ($tmpCommunications as $tmpCommunication) {
                        $communications[] = new SearchHitOpendataContactCommunication(
                            $tmpCommunication->type ?? null,
                            $tmpCommunication->value ?? null,
                        );
                    }
                }
                $array[] = new SearchHitOpendataContact(
                    '',
                    $role,
                    $role ? CodelistHelper::getCodelistEntry('505', $role, $lang) : '',
                    $name,
                    $communications,
                    $street,
                    $code,
                    $pocode,
                    $pobox,
                    $locality,
                    $country ? CountryHelper::getNameFromNumber($country, $lang) : '',
                    $administrative_area,
                );
            }
        }
        return $array;
    }

    private static function getMetadata(HitOpendata $hitOpendata, string $lang): SearchHitOpendataMetadata|false
    {
        $item = $hitOpendata->metadata ?? null;
        if ($item) {
            $issued = $hitOpendata->metadata->issued ?? null;
            $modified = $hitOpendata->metadata->modified ?? null;
            return new SearchHitOpendataMetadata(
                $issued,
                $modified,
            );
        }
        return false;
    }

    private static function getTemporal(HitOpendata $hitOpendata, string $lang): SearchHitOpendataTemporal|false
    {
        if (isset($hitOpendata->temporal)) {
            $accrual_periodicity = $hitOpendata->temporal->accrual_periodicity ?? null;
            $gte = null;
            $lte = null;
            foreach ($hitOpendata->temporal->data_temportal ?? [] as ['date_range' => $dateRange]) {
                $gte = $dateRange['gte'];
                $lte = $dateRange['lte'];
            }
            return new SearchHitOpendataTemporal(
                $accrual_periodicity,
                $gte,
                $lte
            );
        }
        return false;
    }

    private static function getDCAT(HitOpendata $hitOpendata, string $lang): SearchHitOpendataDCAT|false
    {
        $landing_page = $hitOpendata->landing_page ?? null;
        if (isset($landing_page)) {
            return new SearchHitOpendataDCAT(
                $landing_page,
                null,
                null
            );
        }
        return false;
    }

    private static function getSpatial(HitOpendata $hitOpendata, string $lang): SearchHitOpendataSpatial|false
    {
        if (isset($hitOpendata->spatials)) {
            $titles = [];
            $geometries = [];
            $wkts = [];
            $administratives = [];
            foreach ($hitOpendata->spatials as $spatial) {
                $geojson = json_encode((array)$spatial->geometry);
                $geometries[] = $geojson;
                $wkts[] = GeoHelper::transformGeojsonToWKT($geojson);
                $titles[] = $spatial->name;
                $administratives[] = $spatial->administrative;
            }
            $administrative = false;
            if (!empty($administratives)) {
                $administrative = new SearchHitOpendataSpatialAdministrative(
                    $administratives
                );
            }
            if (!empty($geometries)) {
                return new SearchHitOpendataSpatial(
                    $titles,
                    $geometries,
                    $wkts,
                    $administrative
                );
            }
        }
        return false;
    }

    private static function getKeywords(HitOpendata $hitOpendata, string $lang): array
    {
        $array = [];
        if (isset($hitOpendata->keywords)) {
            foreach ($hitOpendata->keywords as $keyword) {
                $term = $keyword->term ?? null;
                $id = $keyword->id ?? null;
                $source = $keyword->source ?? null;
                $key = null;
                if (!empty($term) && !empty($source)) {
                    if (!empty($id) && $source === "THEMES") {
                        $key = CodelistHelper::getCodelistEntryData('6400', $id);
                    }
                    $array[] = new SearchHitOpendataKeyword(
                        $term,
                        $id,
                        $source,
                        $key,
                    );
                }
            }
        }
        return $array;
    }

    private static function getDistributions(\stdClass $hitOpendata, string $lang): array
    {
        $array = [];

        $items = ElasticsearchHelper::getValueArray($hitOpendata, 'distributions');
        foreach ($items as $item) {
            $formats = $item->format ?? null;
            $access_url = $item->access_url ?? null;
            $modified = $item->modified ?? null;
            $title = $item->title ?? null;
            $description = $item->description ?? null;
            $languages = $item->languages ?? null;
            $availability = $item->availability ?? null;
            $license = false;
            if (isset($item->license)) {
                $tmpLicense = $item->license;
                if ($tmpLicense) {
                    $license = new SearchHitOpendataDistributionLicense(
                        $tmpLicense->url ?? null,
                        $tmpLicense->name ?? null,
                        $tmpLicense->attribution_by_text ?? null,
                    );
                }
            }
            $array[] = new SearchHitOpendataDistribution(
                $formats,
                $access_url,
                $modified,
                $title,
                $description,
                $license,
                $languages,
                $availability,
            );
        }
        return $array;
    }
}