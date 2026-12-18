<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Spatial\VerticalExtent;

class Spatial
{
    public ?string $description;
    public ?VerticalExtent $vertical_extent;

    public function __construct()
    {
    }

    public static function parse(?\stdClass $entry): self|null {
        if (isset($entry)) {
            $spatial = new self();
            $spatial->description = ElasticsearchHelper::getValue($entry, 'description') ?? null;
            $spatial->vertical_extent = VerticalExtent::parse(ElasticsearchHelper::getValue($entry, 'vertical_extent')) ?? null;
            return $spatial;
        }
        return null;
    }
}