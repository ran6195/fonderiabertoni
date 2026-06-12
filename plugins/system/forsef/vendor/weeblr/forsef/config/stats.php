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

use Weeblr\Wblib\Forsef\System;

// Security check to ensure this file is being included by a parent file.
defined('_JEXEC') || defined('WBLIB_EXEC') || die;

return [
	'doNotStore'    => [
		'retentionDays',
		'displayDays'
	],
	'config'        => [
		'enabledPerUrl' => true,
		'enabledPerDay' => true,

		// hardcoded
		'retentionDays' => 30,
		'displayDays'   => 10
	],
	'enforcedTypes' => []
];

