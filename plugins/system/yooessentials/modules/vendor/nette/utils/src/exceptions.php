<?php

/**
 * This file is part of the Nette Framework (https://nette.org)
 * Copyright (c) 2004 David Grudl (https://davidgrudl.com)
 */
declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\Nette;

/**
 * The value is outside the allowed range.
 * @internal
 */
class ArgumentOutOfRangeException extends \InvalidArgumentException
{
}
/**
 * The object is in a state that does not allow the requested operation.
 * @internal
 */
class InvalidStateException extends \RuntimeException
{
}
/**
 * The requested feature is not implemented.
 * @internal
 */
class NotImplementedException extends \LogicException
{
}
/**
 * The requested operation is not supported.
 * @internal
 */
class NotSupportedException extends \LogicException
{
}
/**
 * The requested feature is deprecated and no longer available.
 * @internal
 */
class DeprecatedException extends NotSupportedException
{
}
/**
 * Cannot access the requested class property or method.
 * @internal
 */
class MemberAccessException extends \Error
{
}
/**
 * Failed to read from or write to a file or stream.
 * @internal
 */
class IOException extends \RuntimeException
{
}
/**
 * The requested file does not exist.
 * @internal
 */
class FileNotFoundException extends IOException
{
}
/**
 * The requested directory does not exist.
 * @internal
 */
class DirectoryNotFoundException extends IOException
{
}
/**
 * The provided argument has invalid type or format.
 * @internal
 */
class InvalidArgumentException extends \InvalidArgumentException
{
}
/**
 * The requested array or collection index does not exist.
 * @internal
 */
class OutOfRangeException extends \OutOfRangeException
{
}
/**
 * The returned value has unexpected type or format.
 * @internal
 */
class UnexpectedValueException extends \UnexpectedValueException
{
}
/**
 * Houston, we have a problem.
 * @internal
 */
class ShouldNotHappenException extends \LogicException
{
}
