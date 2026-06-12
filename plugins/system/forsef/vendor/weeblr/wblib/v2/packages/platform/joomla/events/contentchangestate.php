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
 * Hook into the Joomla onChangeState event
 */
class ContentChangestate extends Baseevent
{
	/**
	 * @var string
	 */
	protected $eventName = 'onChangeState';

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
		$parsedArguments['pks']     = method_exists($event, 'getPks') ? $event->getPks() : null;
		$parsedArguments['value']   = method_exists($event, 'getValue') ? $event->getValue() : false;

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
		$parsedArguments['pks']     = $arguments[1] ?? null;
		$parsedArguments['value']   = $arguments[2] ?? false;

		return $parsedArguments;
	}
}
