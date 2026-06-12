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

namespace Weeblr\Forsef\Data;

// Security check to ensure this file is being included by a parent file.
defined('_JEXEC') || defined('WBLIB_EXEC') || die;

class Config
{
	public const DISABLED = 0;
	public const ENABLED  = 1;

	// Catgories inclusion
	public const CAT_ALL_NESTED = 0;
	public const CAT_FIRST      = 1;
	public const CAT_LAST       = 2;
	public const CAT_FIRST_TWO  = 3;
	public const CAT_LAST_TWO   = 4;
	public const CAT_NONE       = 5;

	// Slug for uncategorize content
	public const UNCAT_SLUG_ITEM_TITLE = 0;
	public const UNCAT_SLUG_MENU_TITLE = 1;

	public const PROCESS_NORMAL     = 0;
	public const PROCESS_USE_JOOMLA = 1;
	public const PROCESS_BYPASS     = 2;
	public const PROCESS_NON_SEF    = 3;

	public const CONTENT_INSERT_ARTICLE_ID_NONE   = 0;
	public const CONTENT_INSERT_ARTICLE_ID_BEFORE = 1;
	public const CONTENT_INSERT_ARTICLE_ID_AFTER  = 2;
}
