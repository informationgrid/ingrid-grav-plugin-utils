<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\License;

use Grav\Plugin\ElasticsearchHelper;

class License {

    public ?string $name;
    public ?string $name_ref_uri;
    public ?string $source;

    public function __construct(
    )
    {
    }

    public static function parse(?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $license = new self();
                $license->name = ElasticsearchHelper::getValue($entry, 'name') ?? null;
                $license->name_ref_uri = ElasticsearchHelper::getValue($entry, 'name_ref_uri') ?? null;
                $license->source = ElasticsearchHelper::getValue($entry, 'source') ?? null;
                $array[] = $license;
            }
        }
        return $array;
    }
}
