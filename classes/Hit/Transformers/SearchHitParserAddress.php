<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Transformers;

use Grav\Common\Grav;
use Grav\Common\Utils;
use Grav\Plugin\CodelistHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitAddress;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitMetadata;
use Grav\Plugin\SearchResultHit;


class SearchHitParserAddress
{

    public static function parseHits(HitAddress $hitAddress, string $lang): ?SearchResultHit
    {
        $address = new SearchResultHit($hitAddress->title);
        if (isset($hitAddress->id)) {
            $address->uuid = $hitAddress->id;
        }
        $address->type = self::getType($hitAddress);
        $address->type_name = CodelistHelper::getCodelistEntry(["8000"], $address->type, $lang);;
        $address->datatypes = ['address'];

        if (isset($hitAddress->description)) {
            $address->summary = $hitAddress->description;
        }
        if (isset($hitAddress->references) || isset($hitAddress->service->operations)) {
            $address->links = self::getLinks($hitAddress);
        }
        if (isset($hitAddress->metadata)) {
            $address->partners = isset($hitAddress->metadata->partner) ? [$hitAddress->metadata->partner] : [];
            $address->providers = isset($hitAddress->metadata->provider) ? [$hitAddress->metadata->provider] : [];
            $address->data_source = isset($hitAddress->metadata->datasource->name) ? $hitAddress->metadata->datasource->name : "";
        }
        return $address;
    }

    public static function getLinks(HitAddress $hitAddress): array {
        $array = [];
        if (isset($hitAddress->cross_references)) {
            foreach ($hitAddress->cross_references as $cross_reference) {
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
                        "type" => $cross_reference->document_type ?? null,
                        "typeName" => CodelistHelper::getCodelistEntry(['8000'], $cross_reference->document_type, 'de'),
                        "serviceType" => $cross_reference->content_type ?? null,
                        "kind" => "reference",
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

    private static function getType(HitAddress $hitAddress): string
    {
        if (isset($hitAddress->document_type)) {
            switch ($hitAddress->document_type) {
                case "InGridInstitutionDoc":
                    return "0";
                case "InGridUnitDoc":
                    return "1";
                case "InGridPersonDoc":
                    return "2";
                default:
                    return "1";
            }
        }
        return "1";
    }

}