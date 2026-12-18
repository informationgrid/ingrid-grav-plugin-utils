<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Opendata;

use Grav\Plugin\ElasticsearchHelper;

readonly class Distributions {

    public ?string $format;
    public ?string $access_url;
    public ?string $modified;
    public ?string $title;
    public ?string $description;
    public ?DistributionsLicense $license;
    public ?array $languages;
    public ?string $availability;

    public function __construct(

    )
    {
    }

    public static function parse(?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $distributions = new self();
                $distributions->format = ElasticsearchHelper::getValue($entry, 'format');
                $distributions->access_url = ElasticsearchHelper::getValue($entry, 'access_url');
                $distributions->modified = ElasticsearchHelper::getValue($entry, 'modified');
                $distributions->title = ElasticsearchHelper::getValue($entry, 'title');
                $distributions->description = ElasticsearchHelper::getValue($entry, 'description');
                $distributions->license = DistributionsLicense::parse(ElasticsearchHelper::getValue($entry, 'license'));
                $distributions->languages = ElasticsearchHelper::getValueArray($entry, 'languages');
                $distributions->availability = ElasticsearchHelper::getValue($entry, 'availability');
                $array[] = $distributions;
            }
        }
        return $array;
    }
}
