<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models;

use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Contact;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Exports;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Keyword;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Metadata;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Reference;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Spatial;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Temporal;

class Hit
{

    public string                         $id;
    public ?string                        $schema;
    public ?Metadata                      $metadata;
    public ?string                        $sort_uuid;
    public string                         $title;
    public ?string                        $description;
    public ?string                        $language;
    /** @var Contact[] $contacts */
    public ?array                         $contacts; // Contact
    /** @var Spatial[] $spatials */
    public ?array                         $spatials; // Spatial
    public ?array                         $crs;
    public ?Temporal                      $temporal;
    /** @var Keyword[] $keywords */
    public ?array                         $keywords; // Keyword
    /** @var Reference[] $references */
    public ?array                         $references; // Reference
    public ?array                         $fulltext;
    public ?Exports                       $exports;
    public ?array                         $tags;

    public function __construct(string $id)
    {
        $this->id = $id;
    }
}