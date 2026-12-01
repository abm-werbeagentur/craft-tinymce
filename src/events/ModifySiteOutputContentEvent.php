<?php

namespace abmat\tinymce\events;

use yii\base\Event;

/**
 * Modify site output content event.
 */
class ModifySiteOutputContentEvent extends Event
{
    /**
     * @var string The content that will be rendered
     */
    public string $content;

    /**
     * @var int|null The site ID the content belongs to
     */
    public ?int $siteId = null;
}
