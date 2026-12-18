<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;

class CodelistReference
{
    public ?string $title;
    public ?string $date;
    public ?string $version;

    public function __construct()
    {
    }

    public static function parse (?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $codelist_reference = new self();
                $codelist_reference->title = ElasticsearchHelper::getValue($entry, 'title') ?? null;
                $codelist_reference->date = ElasticsearchHelper::getValue($entry, 'date') ?? null;
                $codelist_reference->version = ElasticsearchHelper::getValue($entry, 'version') ?? null;
                $array[] = $codelist_reference;
            }
        }
        return $array;
    }
}