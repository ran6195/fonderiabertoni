<?php
/**
 * Project:                 4SEF
 *
 * @package          4SEF
 * @copyright        Copyright Weeblr llc - 2022 -2026
 * @author           Yannick Gaultier - Weeblr llc
 * @license          GNU General Public License version 3; see LICENSE.md
 * @version          3.0.1.698
 * @date                2026-05-30
 */

namespace Weeblr\Wblib\Forsef\Platform\Joomla\Events;

/**
 * Hook into the onAfterSave event
 */
class Contentaftersave extends Baseevent
{
	/**
	 * @var string
	 */
	protected $eventName = 'onAfterSave';

	/**
	 * @param mixed $arguments
	 * @return array
	 */
	protected function parseArgumentsDefault($arguments)
	{
		/** @var \Joomla\CMS\Event\AbstractEvent $event */
		$event = $arguments[0];

		$parsedArguments = [];

		$parsedArguments['context'] = method_exists($event, 'getContext') ? $event->getContext() : null;
		$parsedArguments['item']    = method_exists($event, 'getItem') ? $event->getItem() : null;
		$parsedArguments['isNew']   = method_exists($event, 'getIsNew') ? $event->getIsNew() : false;
		$parsedArguments['data']    = method_exists($event, 'getData') ? $event->getData() : [];

		return $parsedArguments;
	}

	/**
	 * @param mixed $arguments
	 * @return array
	 */
	protected function parseArgumentsJ3($arguments)
	{
		$parsedArguments = [];

		$parsedArguments['context'] = $arguments[0] ?? null;
		$parsedArguments['item']    = $arguments[1] ?? null;
		$parsedArguments['isNew']   = $arguments[2] ?? false;
		$parsedArguments['data']    = $arguments[3] ?? [];

		return $parsedArguments;
	}
}
