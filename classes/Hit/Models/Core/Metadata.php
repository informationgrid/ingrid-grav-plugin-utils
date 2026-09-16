<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Metadata\Datasource;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Metadata\InGridLanguage;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Metadata\Language;


class Metadata
{
    public function __construct(

        public ?string         $data_type,
        public ?string         $document_type,
        public ?string         $created,
        public ?string         $modified,
        public ?string         $issued,
        public ?string         $partner,
        public ?string         $provider,
        public Language|string|null $language,
        public ?Datasource     $datasource,
    ) {
    }
    public static function parse(\stdClass $entry): self
    {
        $data_type = ElasticsearchHelper::getValue($entry, 'data_type') ?? null;
        $document_type = ElasticsearchHelper::getValue($entry, 'document_type') ?? null;
        $created = ElasticsearchHelper::getValue($entry, 'created') ?? null;
        $modified = ElasticsearchHelper::getValue($entry, 'modified') ?? null;
        $issued = ElasticsearchHelper::getValue($entry, 'issued') ?? null;
        $partner = ElasticsearchHelper::getValue($entry, 'partner') ?? null;
        $provider = ElasticsearchHelper::getValue($entry, 'provider') ?? null;
        $language = Language::parse(ElasticsearchHelper::getValue($entry, 'language') ?? null);
        $datasource = Datasource::parse(ElasticsearchHelper::getValue($entry, 'datasource') ?? null);
        return new self(
            $data_type,
            $document_type,
            $created,
            $modified,
            $issued,
            $partner,
            $provider,
            $language,
            $datasource,
        );
    }
}