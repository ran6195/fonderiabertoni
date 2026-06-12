<?php
/**
 * Project:                 4SEF
 */

namespace Weeblr\Wblib\Forsef\System;

// no direct access
defined('_JEXEC') || defined('WBLIB_Forsef_ROOT_PATH') || die;

/**
 * Utilities to load/parse xml
 *
 * @since    0.2.8
 */
class Xml
{
	public static function fromFile($input, $class = 'SimpleXMLElement')
	{
		return self::_xml($input, $class, 'file');
	}

	public static function fromString($input, $class = 'SimpleXMLElement')
	{
		return self::_xml($input, $class, 'string');
	}

	/**
	 * Remove invalid UTF-8 character from string
	 *
	 * @param string $string
	 * @return string
	 */
	public static function sanitizeUTF8($string)
	{
		$output = preg_replace('/[^\x{0009}\x{000a}\x{000d}\x{0020}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $string);

		if (is_null($output))
		{
			return filter_var($string, FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH);
		}

		return $output;
	}

	private static function _xml($input, $class, $type)
	{
		$class = is_null($class)
			? 'SimpleXMLElement'
			: $class;

		// Disable libxml errors and allow to fetch error information as needed
		$errorSetting = libxml_use_internal_errors(true);

		$xml = $type === 'file'
			? simplexml_load_file($input, $class)
			: $xml = simplexml_load_string($input, $class);

		if ($xml === false)
		{
			foreach (libxml_get_errors() as $error)
			{
				Log::libraryError('%s::%d: %s', __METHOD__, __LINE__, $error);
			}
			libxml_clear_errors();
		}

		libxml_use_internal_errors($errorSetting);

		return $xml;
	}
}