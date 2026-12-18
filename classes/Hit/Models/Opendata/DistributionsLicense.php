<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Opendata;

use Grav\Plugin\ElasticsearchHelper;

readonly class DistributionsLicense {

    public ?string $url;
    public ?string $name;
    public ?string $attribution_by_text;
    public ?array $languages;

    public function __construct(
    )
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $license = new self();
            $license->url = ElasticsearchHelper::getValue($entry, 'url');
            $license->name = ElasticsearchHelper::getValue($entry, 'name');
            $license->attribution_by_text = ElasticsearchHelper::getValue($entry, 'attribution_by_text');
            $license->languages = ElasticsearchHelper::getValueArray($entry, 'languages');
            return $license;
        }
        return null;
    }

}
