<?php

namespace abmat\tinymce;

use craft\htmlfield\HtmlFieldData;

/**
 * Stores TinyMCE field data while preserving the original content for serialization.
 */
class FieldData extends HtmlFieldData
{
    /**
     * @param string $rawContent The original content, including reference tags
     * @param string $content The content to render
     * @param int|null $siteId
     */
    public function __construct(string $rawContent, string $content, ?int $siteId = null)
    {
        parent::__construct($content, $siteId);
        $this->rawContent = $rawContent;
    }
}
