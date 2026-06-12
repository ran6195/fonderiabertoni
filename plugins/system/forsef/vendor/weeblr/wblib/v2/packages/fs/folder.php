<?php
/**
 * Project:                 4SEF
 *
 * @author                  Yannick Gaultier - Weeblr llc
 * @copyright               Copyright Weeblr llc - 2022 -2026
 * @package                 4SEF
 * @license                 GNU General Public License version 3; see LICENSE.md
 * @version                 @build_version_full_build@
 *
 * 2026-05-30
 */

namespace Weeblr\Wblib\Forsef\Fs;

/** ensure this file is being included by a parent file */
defined('_JEXEC') || defined('WBLIB_Forsef_ROOT_PATH') || die;

/**
 * Manipulate Path on the file system
 *
 */
class Folder
{
	public static function create($path = '', $mode = 0755)
	{
		return \Joomla\CMS\Version::MAJOR_VERSION >= 6
			? \Joomla\Filesystem\Folder::create($path, $mode)
			: \Joomla\CMS\Filesystem\Folder::create($path, $mode);
	}

	public static function files(
		$path,
		$filter = '.',
		$recurse = false,
		$full = false,
		$exclude = ['.svn', 'CVS', '.DS_Store', '__MACOSX'],
		$excludeFilter = ['^\..*', '.*~'],
		$naturalSort = false
	) {
		return \Joomla\CMS\Version::MAJOR_VERSION >= 6
			? \Joomla\Filesystem\Folder::files(
				$path,
				$filter,
				$recurse,
				$full,
				$exclude,
				$excludeFilter,
				$naturalSort
			)
			: \Joomla\CMS\Filesystem\Folder::files(
				$path,
				$filter,
				$recurse,
				$full,
				$exclude,
				$excludeFilter,
				$naturalSort
			);
	}

	public static function folders(
		$path,
		$filter = '.',
		$recurse = false,
		$full = false,
		$exclude = ['.svn', 'CVS', '.DS_Store', '__MACOSX'],
		$excludeFilter = ['^\..*']
	) {
		return \Joomla\CMS\Version::MAJOR_VERSION >= 6
			? \Joomla\Filesystem\Folder::folders(
				$path,
				$filter,
				$recurse,
				$full,
				$exclude,
				$excludeFilter
			)
			: \Joomla\CMS\Filesystem\Folder::folders(
				$path,
				$filter,
				$recurse,
				$full,
				$exclude,
				$excludeFilter
			);
	}

	public static function move($src, $dest, $path = '', $useStreams = false)
	{
		return \Joomla\CMS\Version::MAJOR_VERSION >= 6
			? \Joomla\Filesystem\Folder::move($src, $dest, $path, $useStreams)
			: \Joomla\CMS\Filesystem\Folder::move($src, $dest, $path, $useStreams);
	}

	public static function delete($toDelete)
	{
		return \Joomla\CMS\Version::MAJOR_VERSION >= 6
			? \Joomla\Filesystem\Folder::delete($toDelete)
			: \Joomla\CMS\Filesystem\Folder::delete($toDelete);
	}
}
