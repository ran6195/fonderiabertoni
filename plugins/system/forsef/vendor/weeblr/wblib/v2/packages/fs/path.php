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

use Weeblr\Wblib\Forsef\Wb;

/** ensure this file is being included by a parent file */
defined('_JEXEC') || defined('WBLIB_Forsef_ROOT_PATH') || die;

/**
 * Manipulate Path on the file system
 *
 */
class Path
{
	public static function isOwner($path)
	{
		return \Joomla\CMS\Version::MAJOR_VERSION >= 6
			? \Joomla\Filesystem\Path::isOwner($path)
			: \Joomla\CMS\Filesystem\Path::isOwner($path);
	}

	public static function setPermissions($path, $filemode = '0644', $foldermode = '0755')
	{
		return \Joomla\CMS\Version::MAJOR_VERSION >= 6
			? \Joomla\Filesystem\Path::setPermissions($path, $filemode, $foldermode)
			: \Joomla\CMS\Filesystem\Path::setPermissions($path, $filemode, $foldermode);
	}

	public static function clean($path, $ds = \DIRECTORY_SEPARATOR)
	{
		return \Joomla\CMS\Version::MAJOR_VERSION >= 6
			? \Joomla\Filesystem\Path::clean($path, $ds)
			: \Joomla\CMS\Filesystem\Path::clean($path, $ds);
	}
}
