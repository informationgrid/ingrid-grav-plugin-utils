<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Transformers;

use Grav\Common\Grav;
use Grav\Common\Utils;
use Grav\Plugin\CodelistHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitMetadata;
use Grav\Plugin\SearchResultHit;


class SearchHitParserMetadata
{

    public static function parseHits(HitMetadata $hitMetadata, string $lang): ?SearchResultHit
    {
        $metadata = new SearchResultHit($hitMetadata->title);
        if (isset($hitMetadata->id)) {
            $metadata->uuid = $hitMetadata->id;
        }
        $metadata->type = self::getType($hitMetadata);
        $metadata->type_name = CodelistHelper::getCodelistEntry(["8000"], $metadata->type, $lang);;
        $metadata->datatypes = ['metadata'];

        if (isset($hitMetadata->description)) {
            $metadata->summary = $hitMetadata->description;
        }
        if (isset($hitMetadata->references) || isset($hitMetadata->service->operations)) {
            $metadata->links = self::getLinks($hitMetadata);
            $metadata->additional_html_1 = self::getPreviews($hitMetadata);
        }
        if (isset($hitMetadata->licenses)) {
            $metadata->license = self::getLicense($hitMetadata);
        }
        if (isset($hitMetadata->spatials)) {
            $metadata->map_bboxes = self::getBboxes($hitMetadata);
            $metadata->wkts = self::getWkts($hitMetadata);
        }
        if (isset($hitMetadata->keywords)) {
            $metadata->searchterms = self::getSearchterms($hitMetadata);
        }
        if (isset($hitMetadata->metadata)) {
            $metadata->partners = isset($hitMetadata->metadata->partner) ? [$hitMetadata->metadata->partner] : [];
            $metadata->providers = isset($hitMetadata->metadata->provider) ? [$hitMetadata->metadata->provider] : [];
            $metadata->data_source = isset($hitMetadata->metadata->datasource->name) ? $hitMetadata->metadata->datasource->name : "";
        }
        if (isset($hitMetadata->tags)) {
            $metadata->isInspire = in_array("isInspire", $hitMetadata->tags);
            $metadata->isOpendata = in_array("isOpendata", $hitMetadata->tags);
            $metadata->isHVD = in_array("isHvd", $hitMetadata->tags);
        }
        if (isset($hitMetadata->searchterms)) {
            $metadata->isIZG = in_array(strtolower('izg-relevant'), array_map('strtolower', $hitMetadata->searchterms));
        }
        $hitMetadata->hasAccessConstraint = false;
        if (isset($hitMetadata->service)) {
            $metadata->hasAccessConstraint = isset($hitMetadata->service->has_access_constraints) ? $hitMetadata->service->has_access_constraints : false;
        }

        $metadata->time = self::getTime($hitMetadata);

        return $metadata;
    }

    public static function getLinks(HitMetadata $hitMetadata): array {
        $array = [];
        if (isset($hitMetadata->references)) {
            foreach ($hitMetadata->references as $reference) {
                $url = $reference->url;
                $title = $reference->title;

                $format = $reference->type_ref_uri;
                $kind = "other";
                if (str_ends_with($format, "9990")) {
                    $kind = "download";
                } else if (str_ends_with($format, "3600")) {
                    $kind = "reference";
                }
                $array[] = [
                    "url" => $url,
                    "title" => $title ?? $url,
                    "serviceType" => $reference->content_type,
                    "type" => str_ends_with($format, "3600") ? "1" : null,
                    "typeName" => str_ends_with($format, "3600") ? CodelistHelper::getCodelistEntry('8000', '1', 'de') : null,
                    "kind" => $kind,
                ];
            }
        }

        if (isset($hitMetadata->cross_references)) {
            foreach ($hitMetadata->cross_references as $cross_reference) {
                $uuid = $cross_reference->uuid;
                $title = $cross_reference->name;

                if (str_starts_with($uuid, "http")) {
                    $array[] = [
                        "url" => $uuid,
                        "title" => !empty($title) ? $title : $uuid,
                        "kind" => "other",
                    ];
                } else {
                    $array[] = [
                        "uuid" => $uuid,
                        "title" => $title,
                        "type" => $cross_reference->document_type,
                        "typeName" => CodelistHelper::getCodelistEntry(['8000'], $cross_reference->document_type, 'de'),
                        "serviceType" => $cross_reference->content_type,
                        "kind" => "reference",
                    ];
                }
            }
        }

        if (isset($hitMetadata->service->operations)) {
            foreach ($hitMetadata->service->operations as $operation) {
                $url = $operation->access_url;
                $name = $operation->name;
                $kind = null;
                switch ($name) {
                    case "LandingPage":
                        $kind = "other";
                        break;
                    case "GetCapabilities":
                        $kind = "access";
                        break;
                }
                if (isset($kind)) {
                    $array[] = [
                        "url" => $url,
                        "title" => $url,
                        "kind" => $kind,
                    ];
                }
            }
        }
        $config = Grav::instance()['config'];
        $theme = $config->get('system.pages.theme');
        $sortLinksASC = $config->get('themes.' . $theme . '.hit_search.link_sort_asc') ?? true;
        if ($sortLinksASC) {
            return Utils::sortArrayByKey($array, "title", SORT_ASC);
        }
        return $array;
    }

    public static function getLicense(HitMetadata $hitMetadata): null|array|\stdClass {
        if (isset($hitMetadata->licenses)) {
            foreach (array_filter($hitMetadata->licenses, function ($license) {
                return $license->type == "useConstraints";
            }) as $useConstraints) {

                if (isset($useConstraints->items)) {
                    foreach ($useConstraints->items as $license) {
                        $codelist = CodelistHelper::splitCodelistValue($license->name_ref_uri);
                        $item = json_decode(CodelistHelper::getCodelistEntryData([$codelist["list"]], $codelist["key"]));
                        if (isset($item)) {
                            return $item;
                        }
                        return [
                            "name" => $license->source,
                        ];
                    }
                }
            }
        }
        return null;
    }

    public static function getPreviews(HitMetadata $hitMetadata): array {
        $array = [];
        if (isset($hitMetadata->references)) {
            foreach (array_filter($hitMetadata->references, function ($reference) {
                return $reference->type == "graphicOverview";
            }) as $reference) {
                $array[] = [
                    "url" => $reference->url,
                    "title" => $reference->title
                ];
            }
        }
        return $array;
    }

    public static function getBboxes(HitMetadata $hitMetadata): array {
        $array = [];
        if (isset($hitMetadata->spatials)) {
            foreach (array_filter($hitMetadata->spatials, function ($spatial) {
                return isset($spatial->bbox) && !empty($spatial->bbox);
            }) as $spatial) {
                $array[] = [
                    "title" => $spatial->name ?? $hitMetadata->title,
                    "westBoundLongitude" => (float)$spatial->bbox[0],
                    "southBoundLatitude" => (float)$spatial->bbox[1],
                    "eastBoundLongitude" => (float)$spatial->bbox[2],
                    "northBoundLatitude" => (float)$spatial->bbox[3],
                ];
            }
        }
        return $array;
    }

    public static function getWkts(HitMetadata $hitMetadata): array {
        $array = [];
        if (isset($hitMetadata->spatials)) {
            foreach (array_filter($hitMetadata->spatials, function ($spatial) {
                return !isset($spatial->bbox) && isset($spatial->geometry);
            }) as $spatial) {
                $array[] = $spatial->geometry;
            }
        }
        return $array;
    }

    public static function getSearchterms(HitMetadata $hitMetadata): array {
        $array = [];
        if (isset($hitMetadata->keywords)) {
            foreach ($hitMetadata->keywords as $keyword) {
                $array[] = $keyword->term;
            }
        }
        return $array;
    }

    private static function getType(HitMetadata $hitMetadata): string
    {
        if (isset($hitMetadata->document_type)) {
            switch ($hitMetadata->document_type) {
                case "InGridGeoDataset":
                    return "1";
                case "InGridDataCollection":
                    return "5";
                case "InGridGeoService":
                    return "3";
                case "InGridInformationSystem":
                    return "6";
                case "InGridPublication":
                    return "2";
                case "InGridProject":
                    return "4";
                case "InGridSpecialisedTask":
                    return "0";
                case "InGridAlgorithm":
                    return "7";
                default:
                    return "1";
            }
        }
        return "1";
    }

    private static function getTime(HitMetadata $hitMetadata): array
    {
        $date = $hitMetadata->temporal->data->date ?? null;
        $t0 = null;
        $t1 = $hitMetadata->temporal->data->date_range->start ?? null;
        $t2 = $hitMetadata->temporal->data->date_range->end ?? null;
        $data_type = $hitMetadata->temporal->data->type ?? null;
        $type = "";
        if ($date) {
            if ($data_type == "range") {
                $interval_from = $hitMetadata->temporal->data->interval_from ?? null;
                $interval_to = $hitMetadata->temporal->data->interval_to ?? null;
                if ($interval_from == "date" && $interval_to == "date") {
                    $type = "bis";
                    $t2 = $date;
                } else if ($interval_from == "not-available" && $interval_to == "date") {
                    $type = "bis";
                    $t2 = $date;
                } else if ($interval_from == "date" && $interval_to == "not-available") {
                    $type = "seit";
                    $t1 = $date;
                } else if ($interval_from == "date" && $interval_to == "continuously") {
                    $type = "seitX";
                    $t1 = $date;
                }
            } else {
                $type = "am";
                $t0 = $date;
            }
        } elseif ($t1 && $t2){
            $type = "von";
        }
        return [
            "type" => $type,
            "t0" => $t0,
            "t1" => $t1,
            "t2" => $t2,
        ];
    }
}