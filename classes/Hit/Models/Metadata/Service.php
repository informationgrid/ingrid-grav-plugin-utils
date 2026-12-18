<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Service\Doi;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Service\Operations;

class Service
{
    public ?string                    $type;
    public ?array                     $classifications;
    public ?array                     $versions;
    /** @var Operations[] $operations */
    public ?array                     $operations;
    public ?string                    $environment_description;
    public ?string                    $service_history;
    public ?array                     $additional_information;
    public ?bool                      $has_access_constraints;
    public ?Doi                       $doi;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $service = new self();
            $service->type = ElasticsearchHelper::getValue($entry, 'type');
            $service->classifications = ElasticsearchHelper::getValueArray($entry, 'classifications');
            $service->versions = ElasticsearchHelper::getValueArray($entry, 'versions');
            $service->operations = Operations::parse(ElasticsearchHelper::getValueArray($entry, 'operations'));
            $service->environment_description = ElasticsearchHelper::getValue($entry, 'environment_description');
            $service->service_history = ElasticsearchHelper::getValue($entry, 'service_history');
            $service->additional_information = ElasticsearchHelper::getValueArray($entry, 'additional_information');
            $service->has_access_constraints = ElasticsearchHelper::getValue($entry, 'has_access_constraints');
            $service->doi = Doi::parse(ElasticsearchHelper::getValue($entry, 'doi')) ?? null;
            return $service;
        }
        return null;
    }
}