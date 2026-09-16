<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models;

use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Exports;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Metadata;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Temporal;

class Hit
{

    public string                         $id;
    public ?string                        $schema;
    public ?Metadata                      $metadata;
    public ?string                        $sort_uuid;
    public string                         $title;
    public string                         $description;
    public ?string                        $language;
    public ?array                         $contacts; // Contact
    public ?array                         $spatials; // Spatial
    public ?array                         $crs;
    public ?Temporal                      $temporal;
    public ?array                         $keywords; // Keyword
    public ?array                         $references; // Reference
    public ?array                         $fulltext;
    public ?Exports                       $exports;

    public function __construct(string $id)
    {
        $this->id = $id;
    }
}