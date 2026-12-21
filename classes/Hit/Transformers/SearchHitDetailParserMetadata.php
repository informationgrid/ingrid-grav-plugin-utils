<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Transformers;

use Grav\Common\Grav;
use Grav\Common\Utils;
use Grav\Plugin\CodelistHelper;
use Grav\Plugin\CountryHelper;
use Grav\Plugin\DetailMetadataISO;
use Grav\Plugin\IdfHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\HitMetadata;
use Grav\Plugin\SearchResultHit;


class SearchHitDetailParserMetadata
{

    public static function parseHits(HitMetadata $hitMetadata, string $lang): ?DetailMetadataISO
    {
        $metadata = new DetailMetadataISO($hitMetadata->id);
        $metadata->parentUuid = $hitMetadata->parent_identifier ?? null;
        $metadata->metaClass = self::getType($hitMetadata);
        $metadata->metaClassName = CodelistHelper::getCodelistEntry(["8000"], $metadata->metaClass, $lang);
        $metadata->langCode = "";

        $metadata->title = $hitMetadata->title;
        $metadata->altTitle = isset($hitMetadata->alternate_title) ? [$hitMetadata->alternate_title] : null;
        $metadata->summary = $hitMetadata->description;
        $hitMetadata->hasAccessConstraint = false;
        if (isset($hitMetadata->service)) {
            $metadata->hasAccessConstraint = isset($hitMetadata->service->has_access_constraints) ?? $hitMetadata->service->has_access_constraints;
        }
        $metadata->previews = self::getPreviews($hitMetadata);
        $metadata->mapUrl = "";
        $metadata->mapUrlClient = "";
        $metadata->links = [];
        $metadata->contacts = self::getContacts($hitMetadata, $lang);

        self::getTimeRefs($hitMetadata, $metadata, $lang);
        self::getMapRefs($hitMetadata, $metadata, $lang);
        self::getUseRefs($hitMetadata, $metadata, $lang);
        self::getKeywords($hitMetadata, $metadata, $lang);
        self::getInfoRefs($hitMetadata, $metadata->metaClass, $metadata, $lang);
        self::getDataQualityRefs($hitMetadata, $metadata);
        self::getAdditionalFields($hitMetadata, $metadata, $lang);
        self::getMetaInfoRefs($hitMetadata, $hitMetadata->id, $hitMetadata->metadata->datasource->name, $hitMetadata->metadata->provider, $metadata, $lang);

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
            $tmpData = $hitMetadata->metadata;
            $metadata->partners = isset($tmpData->partner) ? [$tmpData->partner] : [];
            $metadata->providers = isset($tmpData->provider) ? [$tmpData->provider] : [];
            $metadata->dataSourceName = isset($tmpData->datasource->name) ? $tmpData->datasource->name : "";
        }
        if (isset($hitMetadata->tags)) {
            $metadata->isInspire = in_array("isInspire", $hitMetadata->tags);
            $metadata->isOpendata = in_array("isOpendata", $hitMetadata->tags);
            $metadata->isHVD = in_array("isHvd", $hitMetadata->tags);
        }
        if (isset($hitMetadata->searchterms)) {
            $metadata->isIZG = in_array(strtolower('izg-relevant'), array_map('strtolower', $hitMetadata->searchterms));
        }

        return $metadata;
    }

    private static function getLinks(HitMetadata $hitMetadata): array {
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
                        "type" => $cross_reference->document_type ?? null,
                        "typeName" => CodelistHelper::getCodelistEntry(['8000'], $cross_reference->document_type, 'de'),
                        "serviceType" => $cross_reference->content_type ?? null,
                        "description" => $cross_reference->description ?? null,
                        "kind" => "object",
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

    private static function getLicense(HitMetadata $hitMetadata): null|array|\stdClass {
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

    private static function getPreviews(HitMetadata $hitMetadata): array {
        $array = [];
        if (isset($hitMetadata->references)) {
            foreach (array_filter($hitMetadata->references, function ($reference) {
                return $reference->type == "graphicOverview";
            }) as $reference) {
                $array[] = [
                    "url" => $reference->url,
                    "descr" => $reference->title
                ];
            }
        }
        return $array;
    }

    private static function getBboxes(HitMetadata $hitMetadata): array {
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

    private static function getGeographicElements(HitMetadata $hitMetadata, string $lang): array
    {
        $array = [];
        if (isset($hitMetadata->spatials)) {
            foreach (array_filter($hitMetadata->spatials, function ($spatial) {
                return isset($spatial->bbox) && !empty($spatial->bbox);
            }) as $spatial) {
                $item = [];
                $item[] = array(
                    "value" => $spatial->name ?? '',
                    "type" => "text"
                );

                $westBoundLongitude = $spatial->bbox[0];
                $southBoundLatitude = $spatial->bbox[1];
                $eastBoundLongitude = $spatial->bbox[2];
                $northBoundLatitude = $spatial->bbox[3];

                $value = null;
                if(isset($southBoundLatitude) && isset($westBoundLongitude)) {
                    $value = round((float) $southBoundLatitude, 3) . "° / " . round((float) $westBoundLongitude, 3) . "°";
                }
                $item[] = array(
                    "value" => $value ?? '',
                    "type" => "text"
                );
                $value = null;
                if (isset($eastBoundLongitude) && isset($northBoundLatitude)) {
                    $value = round((float) $northBoundLatitude, 3) . "° / " . round((float) $eastBoundLongitude, 3) . "°";
                }
                $item[] = array(
                    "value" => $value ?? '',
                    "type" => "text"
                );
                $array[] = $item;
            }
        }
        return $array;
    }

    private static function getWkts(HitMetadata $hitMetadata): array {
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

    private static function getSearchterms(HitMetadata $hitMetadata): array {
        $array = [];
        if (isset($hitMetadata->keywords)) {
            foreach ($hitMetadata->keywords as $keyword) {
                $array[] = $keyword->term;
            }
        }
        return $array;
    }

    public static function getContacts(HitMetadata $hitMetadata, string $lang): array {
        $array = [];
        if (isset($hitMetadata->contacts)) {
            foreach ($hitMetadata->contacts as $contact) {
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

    private static function getKeywords(HitMetadata $hitMetadata, DetailMetadataISO &$metadata, string $lang)
    {
        $metadata->inspireThemes = array_column(
            array_filter($hitMetadata->keywords ?? [], fn($keyword) => $keyword->source === 'inspire_themes'),
            'term'
        );
        $metadata->priorityDataset = array_column(
            array_filter($hitMetadata->keywords ?? [], fn($keyword) => $keyword->source === 'inspire_priority_data_set'),
            'term'
        );
        $metadata->spatialScope = array_column(
            array_filter($hitMetadata->keywords ?? [], fn($keyword) => $keyword->source === 'inspire_spatial_scope'),
            'term'
        );
        $metadata->gemetConcepts = array_column(
            array_filter($hitMetadata->keywords ?? [], fn($keyword) => $keyword->source === 'gemet'),
            'term'
        );
        $metadata->invekos = array_column(
            array_filter($hitMetadata->keywords ?? [], fn($keyword) => $keyword->source === 'invekos'),
            'term'
        );
        $metadata->hvd = array_column(
            array_filter($hitMetadata->keywords ?? [], fn($keyword) => $keyword->source === 'high-value'),
            'term'
        );
        $metadata->searchTerms = array_column(
            array_filter($hitMetadata->keywords ?? [], fn($keyword) => ($keyword->source === 'free') || ($keyword->source === 'umthes')),
            'term'
        );
    }

    private static function getInfoRefs(HitMetadata $hitMetadata, ?string $metaClass, DetailMetadataISO &$metadata, string $lang)
    {
        $metadata->advGroup = array_column(
            array_filter($hitMetadata->keywords ?? [], fn($keyword) => $keyword->source === 'adv'),
            'term'
        );
        $metadata->topicCategory = array_column(
            array_filter($hitMetadata->keywords ?? [], fn($keyword) => $keyword->source === 'iso_topics'),
            'term'
        );
        $metadata->classifications = $hitMetadata->service->classifications ?? null;
        $metadata->lineageStatement = $hitMetadata->lineage->statement ?? null;
        $metadata->serviceType = $hitMetadata->service->type ?? null;
        $metadata->serviceTypeVersions = $hitMetadata->service->versions ?? null;
        $metadata->resolutions = self::getResolutions($hitMetadata);
        $metadata->environmentDescription = $hitMetadata->service->environment_description ?? null;
        $metadata->processStepDescriptions = isset($hitMetadata->service->service_history) ? [$hitMetadata->service->service_history] : null;
        if (!isset($metadata->processStepDescriptions)) {
            $metadata->processStepDescriptions = $hitMetadata->process_step_description ?? null;
        }
        // $metadata->sourceDescriptions = self::getLineageSource($node, $lang);
        // $metadata->supplementalInformation = IdfHelper::getNodeValue($node, $xpathExpression);
        // $metadata->supplementalInformationAbstract = IdfHelper::getNodeValue($node, $xpathExpression);
        $metadata->operations = self::getOperations($hitMetadata);
        // $metadata->operationConnectPoint = self::getConnectPoint($node);
        $metadata->identifierCode = $hitMetadata->datasource_identifier ?? null;
        $metadata->spatialRepresentations = $hitMetadata->spatial_representation->types ?? null;
        // $metadata->includedWithDataset = IdfHelper::getNodeValue($node, $xpathExpression);
        // $metadata->featureTypes = IdfHelper::getNodeValueList($node, $xpathExpression);
        $metadata->featureCatalogues = self::getFeatureCatalogues($hitMetadata);
        // $metadata->symbolCatalogues = self::getSymbolCatalogues($node);
        $metadata->vectors = self::getVectors($hitMetadata, $lang);

        $metadata->literaturAutor = $hitMetadata->publication->author ?? null;
        $metadata->literaturLoc = $hitMetadata->publication->place_of_publication ?? null;;
        $metadata->literaturPublisher = $hitMetadata->publication->publisher ?? null;
        $metadata->literaturPublishLoc = $hitMetadata->publication->location ?? null;
        $metadata->literaturPublishing = $hitMetadata->publication->publishing_house ?? null;
        $metadata->literaturPublishIn = $hitMetadata->publication->published_in ?? null;
        $metadata->literaturPublishYear = $hitMetadata->publication->publication_date ?? null;
        $metadata->literaturVolume = $hitMetadata->publication->volume ?? null;
        $metadata->literaturSide = $hitMetadata->publication->pages ?? null;
        $metadata->literaturIsbn = $hitMetadata->publication->isbn ?? null;
        $metadata->literaturTyp = $hitMetadata->publication->document_type ?? null;
        $metadata->literaturBases = isset($hitMetadata->publication->base_data_text) ? [[
            "description" => $hitMetadata->publication->base_data_text
        ]] :  null;
        $metadata->literaturDocInfo = $hitMetadata->publication->bibliographic_data ?? null;
        $metadata->literaturDescription = $hitMetadata->publication->explanation ?? null;

        $metadata->projectLeader = $hitMetadata->project->manager ?? null;
        $metadata->projectMember = $hitMetadata->project->participants ?? null;
        $metadata->projectDescription = $hitMetadata->project->explanation ?? null;

        // $metadata->dataPara = IdfHelper::getNodeValueList($node, $xpathExpression);
        $metadata->dataBase = $hitMetadata->publication->base_data_text ?? null;
        $metadata->dataDescription = $hitMetadata->service->data_description ?? null;
        // $metadata->publishId = IdfHelper::getNodeValue($node, $xpathExpression);
        $metadata->usage = $hitMetadata->specific_usage ?? null;
        $metadata->purpose = $hitMetadata->purpose ?? null;
        // $metadata->legalBasis = IdfHelper::getNodeList($node, $xpathExpression);
        // $metadata->exportCriteria = IdfHelper::getNodeList($node, $xpathExpression);
        // $metadata->languageCode = LanguageHelper::getNamesFromIso639_2(IdfHelper::getNodeValueList($node, $xpathExpression), $lang);
        $metadata->conformity = self::getConformities($hitMetadata, $lang);
        $metadata->dataformat = self::getDataFormats($hitMetadata);
        $metadata->media = self::getMedias($hitMetadata, $lang);
        $metadata->orderInstructions = $hitMetadata->order_info ?? null;
    }

    private static function getTimeRefs(HitMetadata $hitMetadata, DetailMetadataISO &$metadata, string $lang)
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
        $metadata->timeAt = $t0;
        $metadata->timeBegin = $t1;
        $metadata->timeEnd = $t2;
        $metadata->timeFromType = $type;
        $metadata->timeStatus = $hitMetadata->temporal->status ?? null;
        $metadata->timePeriod = $hitMetadata->temporal->maintenance_frequency ?? null;
        $metadata->timeInterval = $hitMetadata->temporal->user_defined_maintenance_frequency_in_sec ?? null;
        //$metadata->timeDescr = IdfHelper::getNodeValue($node, $xpathExpression);
        $metadata->timeCreation = array_values(array_filter($hitMetadata->temporal->data_temportal ?? [], fn($data_temporal) => $data_temporal->date_type === 'created'))[0]->date ?? null;
        $metadata->timePublication = array_values(array_filter($hitMetadata->temporal->data_temportal ?? [], fn($data_temporal) => $data_temporal->date_type === 'first_published'))[0]->date ?? null;
        $metadata->timeRevision = array_values(array_filter($hitMetadata->temporal->data_temportal ?? [], fn($data_temporal) => $data_temporal->date_type === 'last_updated'))[0]->date ?? null;
    }

    private static function getMapRefs(HitMetadata $hitMetadata, DetailMetadataISO &$metadata, string $lang)
    {
        $regionKey = null;
//        if (IdfHelper::getNodeValue($node, "./idf:regionKey") !== null) {
//            $regionKey = array(
//                "key" => IdfHelper::getNodeValue($node, "./idf:regionKey/key"),
//                "url" => IdfHelper::getNodeValue($node, "./idf:regionKey/url")
//            );
//        }
        $metadata->regionKey = $regionKey;
        $metadata->locDescr = $hitMetadata->spatial->description ?? null;
//        $polygons = IdfHelper::getNodeList($node, "./gmd:identificationInfo/*/*/gmd:EX_Extent/gmd:geographicElement/gmd:EX_BoundingPolygon/gmd:polygon/*");
//        $polygonWkts = [];
//        $polygonGeojsons = [];
//        foreach ($polygons as $polygon) {
//            if (isset($polygon)) {
//                $wkt = GeoHelper::transformGML($polygon, 'wkt');
//                $geojson = GeoHelper::transformGML($polygon, 'wkt');
//
//                if ($wkt) {
//                    $polygonWkts[] = GeoHelper::transformGML($polygon, 'wkt');
//                }
//                if ($geojson) {
//                    $polygonGeojsons[] = GeoHelper::transformGML($polygon, 'geojson');
//                }
//            }
//        }
//        $metadata->polygonWkts = $polygonWkts;
//        $metadata->polygonGeojsons = $polygonGeojsons;
          $metadata->bboxes = self::getBBoxes($hitMetadata, $metadata->title);
//        $metadata->bwastrs = self::getBwaStrs($node);
          $metadata->geographicElement = self::getGeographicElements($hitMetadata, $lang);
          $metadata->areaHeight = self::getAreaHeight($hitMetadata, $lang);
//        $metadata->referenceSystemId = self::getReferences($node);
    }

    private static function getUseRefs(HitMetadata $hitMetadata, DetailMetadataISO &$metadata, string $lang)
    {
        $metadata->useConstraints = self::getUseConstraints($hitMetadata, $lang);
        $metadata->accessConstraints = self::getAccessConstraints($hitMetadata);
        $metadata->useLimitations = self::getUseLimitations($hitMetadata);
    }

    private static function getMetaInfoRefs(HitMetadata $hitMetadata, string $id, ?string $datasource, ?string $provider, DetailMetadataISO &$metadata, string $lang)
    {
        $metadata->modTime = $hitMetadata->metadata->modified ?? null;
        $metadata->lang = $hitMetadata->metadata->language ?? null;
//        $metadata->hierarchyLevel = IdfHelper::getNodeValue($node, "./gmd:hierarchyLevel/gmd:MD_ScopeCode/@codeListValue", ["525"], $metadata->langCode ?? $lang);
//        $contact_meta = array(
//            "mail" => IdfHelper::getNodeValueList($node, "./gmd:contact/*/gmd:contactInfo/gmd:CI_Contact/gmd:address/gmd:CI_Address/gmd:electronicMailAddress/*[self::gco:CharacterString or self::gmx:Anchor]"),
//            "role" => IdfHelper::getNodeValue($node, "./gmd:contact/*/gmd:role/gmd:CI_RoleCode/@codeListValue", ["505"], $lang)
//        );
//        $metadata->contactMeta = $contact_meta;
//        $metadata->dataSourceName = $dataSourceName;
//        $metadata->providers = $providers;
//        $metadata->metadataStandardName = IdfHelper::getNodeValue($node, "./gmd:metadataStandardName/*[self::gco:CharacterString or self::gmx:Anchor or .]");
//        $metadata->metadataStandardVersion = IdfHelper::getNodeValue($node, "./gmd:metadataStandardVersion/*[self::gco:CharacterString or self::gmx:Anchor or .]");
//        $metadata->metadataCharacterSet = IdfHelper::getNodeValue($node, "./gmd:characterSet/gmd:MD_CharacterSetCode/@codeListValue", ["510"], $lang);

    }

    private static function getDataQualityRefs(HitMetadata $hitMetadata, DetailMetadataISO &$metadata)
    {
        $metadata->completenessOmission = $hitMetadata->data_quality->completeness_omission ?? null;
        $metadata->accuracyVertical = $hitMetadata->data_quality->position_accuracy->vertical ?? null;
        $metadata->accuracyGeographic = $hitMetadata->data_quality->position_accuracy->horizontal ?? null;
        $metadata->completenessCommission = self::getReportList($hitMetadata, "completenessCommission");
        $metadata->conceptualConsistency = self::getReportList($hitMetadata, "conceptualConsistency");
        $metadata->domainConsistency = self::getReportList($hitMetadata, "domainConsistency");
        $metadata->formatConsistency = self::getReportList($hitMetadata, "formatConsistency");
        $metadata->topologicalConsistency = self::getReportList($hitMetadata, "topologicalConsistency");
        $metadata->temporalConsistency = self::getReportList($hitMetadata, "temporalConsistency");
        $metadata->thematicClassificationCorrectness = self::getReportList($hitMetadata, "thematicClassificationCorrectness");
        $metadata->nonQuantitativeAttributeAccuracy = self::getReportList($hitMetadata, "nonQuantitativeAttributeAccuracy");
        $metadata->quantitativeAttributeAccuracy = self::getReportList($hitMetadata, "quantitativeAttributeAccuracy");
        $metadata->relativeInternalPositionalAccuracy = self::getReportList($hitMetadata, "relativeInternalPositionalAccuracy");
    }

    private static function getAdditionalFields(HitMetadata $hitMetadata, DetailMetadataISO &$metadata, string $lang)
    {
    }

    private static function getOperations(HitMetadata $hitMetadata): array
    {
        $array = [];
        if (isset($hitMetadata->service->operations)) {
            foreach ($hitMetadata->service->operations as $operation) {
                $item = [];

                $item[] = array(
                    "value" => $operation->name,
                    "type" => "text"
                );

                $item[] = array(
                    "value" => $operation->description,
                    "type" => "text"
                );

                $item[] = array(
                    "value" => $operation->access_url,
                    "type" => "text"
                );

                $array[] = $item;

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

    private static function getUseConstraints(HitMetadata $hitMetadata, string $lang): array
    {
        $config = Grav::instance()['config'];
        $theme = $config->get('system.pages.theme');
        $displayUseConstraintsJson = $config->get('themes.' . $theme . '.hit_detail.display_use_constraints_json') ?? true;
        $removeUseConstraintsPrefix = $config->get('themes.' . $theme . '.hit_detail.remove_use_constraints_prefix') ?? false;
        $array = [];
        $constraints = [];
        if (isset($hitMetadata->licenses)) {
            foreach (array_filter($hitMetadata->licenses, function ($license) {
                return $license->type == "useConstraints";
            }) as $useConstraints) {
                if (isset($useConstraints->items)) {
                    foreach ($useConstraints->items as $license) {
                        if (!$displayUseConstraintsJson) {
                            $constraints[] = $license->name;
                        } else {
                            if (isset($license->name_ref_uri)) {
                                $codelist = CodelistHelper::splitCodelistValue($license->name_ref_uri);
                                $item = CodelistHelper::getCodelistEntryData([$codelist["list"]], $codelist["key"]);
                                if (isset($item)) {
                                    $constraints[] = $item;
                                }
                            } else {
                                $constraints[] = $license->name;
                            }
                        }
                        if (isset($license->source)) {
                            $source = $license->source;
                            if (!$removeUseConstraintsPrefix) {
                                $source = 'Quellenvermerk: ' . $source;
                            }
                            $source = self::removeConstraintPrefix($source);
                            $constraints[] = $source;
                        }
                    }
                }
            }
        }
        if (!empty($constraints)) {
            $array['constraints'] = $constraints;
        }
        return $array;
    }

    private static function removeConstraintPrefix(string $value): string
    {
        if (str_starts_with($value, "Nutzungseinschränkungen:")) {
            $value = str_replace("Nutzungseinschränkungen:", "", $value);
        }
        if (str_starts_with($value, "Nutzungsbedingungen:")) {
            $value = str_replace("Nutzungsbedingungen:", "", $value);
        }
        return $value;
    }

    private static function getAccessConstraints(HitMetadata $hitMetadata): array
    {
        $array = [];
        $constraints = [];
        if (isset($hitMetadata->licenses)) {
            foreach (array_filter($hitMetadata->licenses, function ($license) {
                return $license->type == "accessConstraints";
            }) as $useConstraints) {
                if (isset($useConstraints->items)) {
                    foreach ($useConstraints->items as $license) {
                        $constraints[] = $license->name;
                    }
                }
            }
        }
        if (!empty($constraints)) {
            $array['constraints'] = $constraints;
        }
        return $array;
    }

    private static function getUseLimitations(HitMetadata $hitMetadata): array
    {
        $array = [];
        $constraints = [];
        if (isset($hitMetadata->licenses)) {
            foreach (array_filter($hitMetadata->licenses, function ($license) {
                return $license->type == "useLimitations";
            }) as $useConstraints) {
                if (isset($useConstraints->items)) {
                    foreach ($useConstraints->items as $license) {
                        $constraints[] = self::removeConstraintPrefix($license->name);
                    }
                }
            }
        }
        if (!empty($constraints)) {
            $array['constraints'] = $constraints;
        }
        return $array;
    }

    private static function getVectors(HitMetadata $hitMetadata, string $lang): array
    {
        $array = [];
        if (isset($hitMetadata->spatial_representation->vector)) {
            foreach ($hitMetadata->spatial_representation->vector as $vector) {
                $item = [];
                $item[] = array(
                    "value" => $vector->topology ?? '',
                    "type" => "text"
                );

                $item[] = array(
                    "value" => $vector->geometry_type ?? '',
                    "type" => "text"
                );

                $item[] = array(
                    "value" => $vector->number ?? '',
                    "type" => "text"
                );
                $array[] = $item;
            }
        }
        return $array;
    }

    private static function getResolutions(HitMetadata $hitMetadata):array
    {
        $array = [];
//        if (isset($hitMetadata->spatial_resolution_scale)) {
//            $denominators = IdfHelper::getNodeValueList($node, "./gmd:identificationInfo/*/gmd:spatialResolution/gmd:MD_Resolution/gmd:equivalentScale/gmd:MD_RepresentativeFraction/gmd:denominator/gco:Integer");
//            $dpis = [];
//            $meters = [];
//            $tmpNodes = IdfHelper::getNodeList($node, "./gmd:identificationInfo/*/gmd:spatialResolution/gmd:MD_Resolution/gmd:distance/gco:Distance[contains(@uom, 'dpi')]");
//            foreach ($tmpNodes as $tmpNode) {
//                $value = IdfHelper::getNodeValue($tmpNode, ".");
//                $unit = IdfHelper::getNodeValue($tmpNode, "./@uom");
//                $dpis[] = $value . " " . $unit;
//            }
//
//            $tmpNodes = IdfHelper::getNodeList($node, "./gmd:identificationInfo/*/gmd:spatialResolution/gmd:MD_Resolution/gmd:distance/gco:Distance[contains(@uom, 'meter') or contains(@uom, 'mm') or contains(@uom, 'cm') or contains(@uom, 'm') or contains(@uom, 'km')]");
//            foreach ($tmpNodes as $tmpNode) {
//                $value = IdfHelper::getNodeValue($tmpNode, ".");
//                $unit = IdfHelper::getNodeValue($tmpNode, "./@uom");
//                if (str_contains($unit, "meter")) {
//                    $unit = 'm';
//                }
//                $meters[] = $value . " " . $unit;
//            }
//            if (!empty($denominators) or !empty($dpis) or !empty($meters)) {
//                self::addToArray($array, "denominators", $denominators);
//                self::addToArray($array, "dpis", $dpis);
//                self::addToArray($array, "meters", $meters);
//            }
//        }
        return $array;
    }

    private static function getFeatureCatalogues(HitMetadata $hitMetadata): array
    {
        $array = [];
        if (isset($hitMetadata->codelist_references)) {
            foreach ($hitMetadata->codelist_references as $codelist_reference) {
                $item = [];

                $item[] = array(
                    "value" => $codelist_reference->title ?? '',
                    "type" => "text"
                );

                $item[] = array(
                    "value" => $codelist_reference->date ?? '',
                    "type" => "date"
                );

                $item[] = array(
                    "value" => $codelist_reference->version ?? '',
                    "type" => "text"
                );

                $array[] = $item;
            }
        }
        return $array;
    }

    private static function getConformities(HitMetadata $hitMetadata, string $lang): array
    {
        $array = [];
        if (isset($hitMetadata->conformance_result)) {
            foreach ($hitMetadata->conformance_result as $conformance_result) {
                $item = [];

                $item[] = array(
                    "value" => $conformance_result->specification ?? '',
                    "type" => "text"
                );

                $item[] = array(
                    "value" => $conformance_result->publication_date ?? '',
                    "type" => "date"
                );

                $value = "";
                $title = $conformance_result->pass ?? '';
                if (strcmp($title, CodelistHelper::getCodelistEntry(["6000"], "3", $lang)) == 0) {

                } elseif (strcmp($title, CodelistHelper::getCodelistEntry(["6000"], "1", $lang))) {
                    $value = "true";
                } elseif (strcmp($title, CodelistHelper::getCodelistEntry(["6000"], "2", $lang)) == 0) {
                    $value = "false";
                }
                $item[] = array(
                    "value" => $value,
                    "type" => "symbol",
                    "title" => $title
                );

                $item[] = array(
                    "value" => $conformance_result->explanation ?? '',
                    "type" => "text"
                );
                $array[] = $item;
            }
        }
        return $array;
    }

    private static function getDataFormats(HitMetadata $hitMetadata): array
    {
        $array = [];
        return $array;
    }

    private static function getMedias(HitMetadata $hitMetadata, string $lang): array
    {
        $array = [];
        return $array;
    }

    private static function getReportList(HitMetadata $hitMetadata, string $type): array
    {
        $array = [];
        if (isset($hitMetadata->data_quality->qualities)) {
            foreach (array_filter($hitMetadata->data_quality->qualities, function ($quality) use ($type) {
                return $quality->type == $type;
            }) as $quality) {
                $item = [];

                $item[] = array(
                    "value" => $quality->measure_type ?? "",
                    "type" => "text"
                );

                $item[] = array(
                    "value" => $quality->value ?? "",
                    "type" => "text"
                );

                $item[] = array(
                    "value" => $quality->parameter ?? "",
                    "type" => "text"
                );

                $array[] = $item;
            }
        }
        return $array;
    }

    private static function getAreaHeight(HitMetadata $hitMetadata, string $lang): array
    {
        $array = [];
        if (isset($hitMetadata->spatial->vertical_extent)) {
            $vertical_extent = $hitMetadata->spatial->vertical_extent;
            $item = [];
            $item[] = array(
                "value" => (string) $vertical_extent->minimum ?? '',
                "type" => "text"
            );

            $item[] = array(
                "value" => (string) $vertical_extent->maximum ?? '',
                "type" => "text"
            );

            $item[] = array(
                "value" => $vertical_extent->unit ?? '',
                "type" => "text"
            );

            $item[] = array(
                "value" => $vertical_extent->vdatum ?? '',
                "type" => "text"
            );

            $array[] = $item;
        }
        return $array;
    }
}