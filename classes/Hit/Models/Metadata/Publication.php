<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;

class Publication
{
    public ?string $author;
    public ?string $publisher;
    public ?string $published_in;
    public ?string $place_of_publication;
    public ?string $volume;
    public ?string $pages;
    public ?string $publication_date;
    public ?string $location;
    public ?string $isbn;
    public ?string $publishing_house;
    public ?string $document_type;
    public ?string $document_type_ref_uri;
    public ?string $base_data_text;
    public ?string $bibliographic_data;
    public ?string $explanation;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $publication = new self();
            $publication->author = ElasticsearchHelper::getValue($entry, "author");
            $publication->publisher = ElasticsearchHelper::getValue($entry, "publisher");
            $publication->published_in = ElasticsearchHelper::getValue($entry, "published_in");
            $publication->place_of_publication = ElasticsearchHelper::getValue($entry, "place_of_publication");
            $publication->volume = ElasticsearchHelper::getValue($entry, "volume");
            $publication->pages = ElasticsearchHelper::getValue($entry, "pages");
            $publication->publication_date = ElasticsearchHelper::getValueTime($entry, "publication_date");
            $publication->location = ElasticsearchHelper::getValue($entry, "location");
            $publication->isbn = ElasticsearchHelper::getValue($entry, "isbn");
            $publication->publishing_house = ElasticsearchHelper::getValue($entry, "publishing_house");
            $publication->document_type = ElasticsearchHelper::getValue($entry, "document_type");
            $publication->document_type_ref_uri = ElasticsearchHelper::getValue($entry, "document_type_ref_uri");
            $publication->base_data_text = ElasticsearchHelper::getValue($entry, "base_data_text");
            $publication->bibliographic_data = ElasticsearchHelper::getValue($entry, "bibliographic_data");
            $publication->explanation = ElasticsearchHelper::getValue($entry, "explanation"); null;
            return $publication;
        }
        return null;
    }
}