<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Spatial\Administrative;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Spatial\Geometry;

class Spatial
{

    public function __construct(
        public ?string $name,
        public ?Geometry $geometry,
        public ?array $bbox,
        public ?array $wkt,
        public ?array $toponym,
        public ?Administrative $administrative,
    )
    {
    }

    public static function parse (array $entries): array
    {
        $array = [];
        foreach ($entries as $entry) {
            $name = ElasticsearchHelper::getValue($entry, 'name') ?? null;
            $geometry = Geometry::parse(ElasticsearchHelper::getValueArray($entry, 'geometry'));
            $bbox = ElasticsearchHelper::getValueArray($entry, 'bbox') ?? null;
            $wkt = ElasticsearchHelper::getValueArray($entry, 'wkt') ?? null;
            $toponym = ElasticsearchHelper::getValueArray($entry, 'toponym') ?? null;
            $administrative = Administrative::parse(ElasticsearchHelper::getValue($entry, 'administrative'));
            $array[] = new self(
                $name,
                $geometry,
                $bbox,
                $wkt,
                $toponym,
                $administrative,
            );
        }
        return $array;
    }
}