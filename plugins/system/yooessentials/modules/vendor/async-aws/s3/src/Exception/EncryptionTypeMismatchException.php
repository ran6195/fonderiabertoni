<?php

namespace ZOOlanders\YOOessentials\Vendor\AsyncAws\S3\Exception;

use ZOOlanders\YOOessentials\Vendor\AsyncAws\Core\Exception\Http\ClientException;
/**
 * The existing object was created with a different encryption type. Subsequent write requests must include the
 * appropriate encryption parameters in the request or while creating the session.
 * @internal
 */
final class EncryptionTypeMismatchException extends ClientException
{
}
