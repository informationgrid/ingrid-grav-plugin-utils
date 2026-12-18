<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;

class CrossReference
{
    public ?string $uuid;
    public ?string $name;
    public ?string $document_type;
    public ?string $description;
    public ?string $reference_type;
    public ?string $direction;

    public function __construct()
    {
    }

    public static function parse (?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $cross_reference = new self();
                $cross_reference->uuid = ElasticsearchHelper::getValue($entry, 'uuid') ?? null;
                $cross_reference->name = ElasticsearchHelper::getValue($entry, 'name') ?? null;
                $cross_reference->document_type = ElasticsearchHelper::getValue($entry, 'document_type') ?? null;
                $cross_reference->description = ElasticsearchHelper::getValue($entry, 'description') ?? null;
                $cross_reference->reference_type = ElasticsearchHelper::getValue($entry, 'reference_type') ?? null;
                $cross_reference->direction = ElasticsearchHelper::getValue($entry, 'direction') ?? null;
                $array[] = $cross_reference;
            }
        }
        return $array;
    }
}