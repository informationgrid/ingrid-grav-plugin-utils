<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Service;

use Grav\Plugin\ElasticsearchHelper;

class Operations
{
    public ?string $name;
    public ?string $description;
    public ?string $access_url;

    public function __construct()
    {
    }

    public static function parse (?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $rectified = new self();
                $rectified->name = ElasticsearchHelper::getValue($entry, 'name');
                $rectified->description = ElasticsearchHelper::getValue($entry, 'description');
                $rectified->access_url = ElasticsearchHelper::getValue($entry, 'access_url');
                $array[] = $rectified;
            }
        }
        return $array;
    }
}