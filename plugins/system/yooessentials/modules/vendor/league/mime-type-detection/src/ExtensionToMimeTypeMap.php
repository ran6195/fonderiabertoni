<?php

declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\League\MimeTypeDetection;

/** @internal */
interface ExtensionToMimeTypeMap
{
    public function lookupMimeType(string $extension) : ?string;
}
