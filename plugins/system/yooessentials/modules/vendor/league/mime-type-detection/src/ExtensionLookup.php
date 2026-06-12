<?php

declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\League\MimeTypeDetection;

/** @internal */
interface ExtensionLookup
{
    public function lookupExtension(string $mimetype) : ?string;
    /**
     * @return string[]
     */
    public function lookupAllExtensions(string $mimetype) : array;
}
