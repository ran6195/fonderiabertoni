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

use Joomla\CMS\Event\AbstractEvent;

use Weeblr\Wblib\Forsef\Base;
use Weeblr\Wblib\Forsef\Wb;
use Weeblr\Wblib\Forsef\System;

/**
 * A generic abstract handler class
 */
abstract class Baseevent extends Base\Base
{
	/**
	 * @var string
	 */
	protected $eventName = '';

	/**
	 * @var string
	 */
	protected $hookName = '';

	/**
	 * @var string
	 */
	protected $hookType = '';

	/**
	 * @var int Optional platform priority
	 */
	protected $platformPriority = 0;

	/**
	 * Stores factory instance.
	 *
	 * @param array $options Can inject custom factory and platform.
	 *                       string eventName
	 * @throws \Exception
	 */
	public function __construct($options = [])
	{
		parent::__construct($options);

		$this->eventName = Wb\arrayGet($options, 'eventName');
		if (empty($this->eventName))
		{
			throw new \Exception('wbLib: eventName cannot be empty');
		}

		$this->hookName = Wb\arrayGet($options, 'hookName');
		if (empty($this->hookName))
		{
			throw new \Exception('wbLib: hookName cannot be empty');
		}

		$this->hookType         = Wb\arrayGet($options, 'hookType', System\Hook::TYPE_ACTION);
		$this->platformPriority = Wb\arrayGetInt($options, 'platformPriority');
	}

	/**
	 * Attaches the listener() method to the event using the appropriate Joomla mechanism.
	 *
	 * @return self
	 * @throws \Exception
	 */
	public function listen(): self
	{
		$this->platform->registerEventHandler(
			$this->eventName,
			[
				$this,
				'listener'
			],
			$this->platformPriority
		);

		return $this;
	}

	/**
	 * Detaches the listener() method from the event.
	 *
	 * @return self
	 * @throws \Exception
	 */
	public function stopListening(): self
	{
		$this->platform->removeEventHandler(
			$this->eventName,
			[
				$this,
				'listener'
			]
		);
		return $this;
	}

	/**
	 * Normalizer for event arguments.
	 *
	 * @param mixed ...$args The parameters passed by the event dispatcher.
	 * @return mixed The result of the handler execution.
	 */
	public function listener(...$args)
	{
		$arguments = $this->parseArguments(
			\func_get_args()
		);
		return $this->triggerHook($arguments);
	}

	/**
	 * @param mixed $arguments
	 * @return array
	 */
	protected function parseArguments($arguments)
	{
		if (empty($arguments))
		{
			return [];
		}

		// J4+
		return (
			\is_object($arguments[0])
			&&
			($arguments[0] instanceof AbstractEvent)
		)
			? $this->parseArgumentsDefault($arguments)
			: $this->parseArgumentsJ3($arguments);

	}

	/**
	 * @param mixed $arguments
	 * @return array|object
	 */
	protected function parseArgumentsDefault($arguments)
	{
		return $arguments;
	}

	/**
	 * @param mixed $arguments
	 * @return array|object
	 */
	protected function parseArgumentsJ3($arguments)
	{
		return $arguments;
	}

	/**
	 * @param array $arguments
	 * @return mixed
	 */
	protected function triggerHook($arguments)
	{
		$hook = $this->factory->getThe('hook');

		return System\Hook::TYPE_ACTION === $this->hookType
			? $hook->run(
				$this->hookName,
				$arguments
			)
			: $hook->filter(
				$this->hookName,
				$arguments
			);
	}
}
