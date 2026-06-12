<?php
/**
 * Project: 4SEF
 *
 * @package          4SEF
 * @copyright        Copyright Weeblr llc - 2022 -2026
 * @author           Yannick Gaultier - Weeblr llc
 * @license          GNU General Public License version 3; see LICENSE.md
 * @version          3.0.1.698
 * @date        2026-05-30
 */

namespace Weeblr\Forsef\Platform\Integrations;

use Weeblr\Forseo\Helper;

// Security check to ensure this file is being included by a parent file.
defined('_JEXEC') || defined('WBLIB_EXEC') || die;

/**
 * Base class to provide support for an extension.
 */
class Forseo
{
	/**
	 * Rewrite current path (including the amp suffix) to the canonical one.
	 *
	 * @param string $originalPath
	 * @return string
	 */
	public function markdownTransform($originalPath)
	{
		if (!class_exists(Helper\Transform::class))
		{
			return $originalPath;
		}

		$forseoTransformHelper = new Helper\Transform();

		return $forseoTransformHelper->fromMarkdownUrl($originalPath);
	}
}
