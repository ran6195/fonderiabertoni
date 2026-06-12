<?php

namespace ZOOlanders\YOOessentials\Vendor\AsyncAws\S3\Result;

use ZOOlanders\YOOessentials\Vendor\AsyncAws\Core\Response;
use ZOOlanders\YOOessentials\Vendor\AsyncAws\Core\Result;
/** @internal */
class DeleteObjectTaggingOutput extends Result
{
    /**
     * The versionId of the object the tag-set was removed from.
     *
     * @var string|null
     */
    private $versionId;
    public function getVersionId() : ?string
    {
        $this->initialize();
        return $this->versionId;
    }
    protected function populateResult(Response $response) : void
    {
        $headers = $response->getHeaders();
        $this->versionId = $headers['x-amz-version-id'][0] ?? null;
    }
}
