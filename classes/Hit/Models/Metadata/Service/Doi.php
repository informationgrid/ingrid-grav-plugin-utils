<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Service;

use Grav\Plugin\ElasticsearchHelper;

class Doi
{
    public ?string $identifier;
    public ?string $general_resource_type;
    public ?string $resource_type;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $rectified = new self();
            $rectified->identifier = ElasticsearchHelper::getValue($entry, 'identifier');
            $rectified->general_resource_type = ElasticsearchHelper::getValue($entry, 'general_resource_type');
            $rectified->resource_type = ElasticsearchHelper::getValue($entry, 'resource_type');
            return $rectified;
        }
        return null;
    }
}