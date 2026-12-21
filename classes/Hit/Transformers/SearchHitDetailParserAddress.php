<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Transformers;

use Grav\Common\Grav;
use Grav\Common\Utils;
use Grav\Plugin\CodelistHelper;
use Grav\Plugin\CountryHelper;
use Grav\Plugin\DetailAddressISO;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitAddress;


class SearchHitDetailParserAddress
{

    public static function parseHits(HitAddress $hitAddress, string $lang): ?DetailAddressISO
    {
        $address = new DetailAddressISO($hitAddress->id);
        $address->parentUuid = $hitAddress->parent_identifier ?? null;
        $address->addressClass = self::getType($hitAddress);

        $address->title = $hitAddress->title;
        $address->contacts = self::getContacts($hitAddress, $lang);

        if (isset($hitAddress->references)) {
            $address->links = self::getLinks($hitAddress);
        }
        if (isset($hitAddress->metadata)) {
            $tmpData = $hitAddress->metadata;
            $address->partners = isset($tmpData->partner) ? [$tmpData->partner] : [];
            $address->providers = isset($tmpData->provider) ? [$tmpData->provider] : [];
            $address->dataSourceName = isset($tmpData->datasource->name) ? $tmpData->datasource->name : "";
        }
        return $address;
    }

    private static function getLinks(HitAddress $hitAddress): array {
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
                        "description" => $cross_reference->description ?? null,
                        "kind" => "object",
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

    public static function getContacts(HitAddress $hitAddress, string $lang): array {
        $array = [];
        if (isset($hitAddress->contacts)) {
            foreach ($hitAddress->contacts as $contact) {
                $array[] = [
                    "uuid" => "",
                    "type" => "",
                    "role" => $contact->role,
                    "role_name" => CodelistHelper::getCodelistEntryByIso(["505"], $contact->role, $lang),
                    "addresses" => [[
                        "uuid" => $contact->id,
                        "type" => "",
                        "title" => "",
                        "individualName" => "$contact->name",
                        "organisationName" => "",
                        "positionName" => "",
                    ]],
                    "streets" => [$contact->street],
                    "postcode" => $contact->code,
                    "city" => $contact->locality,
                    "country" => isset($contact->country) ? CountryHelper::getNameFromCode($contact->country, $lang): null,
                    "mail" => array_values(array_filter($contact->communications ?? [], fn($communication) => $communication->type === 'email'))[0]->value ?? null,
                    "phone" => array_values(array_filter($contact->communications ?? [], fn($communication) => $communication->type === 'phone'))[0]->value ?? null,
                    "facsimile" => array_values(array_filter($contact->communications ?? [], fn($communication) => $communication->type === 'fax'))[0]->value ?? null,
                    "url" => array_values(array_filter($contact->communications ?? [], fn($communication) => $communication->type === 'website'))[0]->value ?? null,
                    "service_time" => "",
                ];
            }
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