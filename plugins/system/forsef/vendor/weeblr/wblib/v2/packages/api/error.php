<?php
/**
 * Project:                 4SEF
 *
 * @author                  Yannick Gaultier - Weeblr llc
 * @copyright               Copyright Weeblr llc - 2022 -2026
 * @package                 4SEF
 * @license                 GNU General Public License version 3; see LICENSE.md
 * @version                 3.0.1.698
 *
 * 2026-05-30
 *
 */

namespace Weeblr\Wblib\Forsef\Api;

use Weeblr\Wblib\Forsef\System;

defined('_JEXEC') || defined('WBLIB_Forsef_ROOT_PATH') || die;

/**
 * Extended Exception to provide more details about the error.
 */
class Error extends \Exception
{
	/**
	 * @var string
	 */
	protected $details;

	/**
	 * @var array
	 */
	protected $data = [];

	/**
	 * @param   string           $title     The short, descriptive title of the error.
	 * @param   int              $code      The error code (e.g., HTTP status code or an internal error code).
	 * @param   string           $details   The longer, detailed message (the standard exception message).
	 * @param   array            $data      Optional array of information.
	 * @param   \Throwable|null  $previous  The previous exception used for the exception chaining.
	 */
	public function __construct(
		$title,
		$code = System\Http::RETURN_NOT_FOUND,
		$details = '',
		$data = [],
		$previous = null
	) {
		parent::__construct($title, $code, $previous);

		$this->details = $details;
		$this->data    = $data;
	}

	/**
	 * Gets the error title.
	 * @return string
	 */
	public function getTitle(): string
	{
		return $this->getMessage();
	}

	/**
	 * Gets the error details.
	 * @return string
	 */
	public function getDetails(): string
	{
		return $this->details;
	}

	/**
	 * Gets the error data.
	 * @return mixed
	 */
	public function getData()
	{
		return $this->data;
	}

	/**
	 * Renders underlying data as an API error response.
	 *
	 * @param   bool  $includeData
	 * @param   bool  $asJson
	 *
	 * @return array|false|string
	 */
	public function render($includeData = true, $asJson = true)
	{
		$response = [
			'status' => $this->getCode(),
			'data'   => [
				'status' => 'error',
				'errors' => [
					'status'  => 'error',
					'message' => $this->getTitle(),
					'details' => $this->getDetails(),
				]
			]
		];

		if ($includeData)
		{
			$response['data']['errors']['data'] = $this->getData();
		}

		return $asJson
			? \json_encode(
				$response,
				JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
			)
			: $response;
	}

	/**
	 * Renders the error and respond to callers.
	 *
	 * @param   bool   $includeData
	 * @param   array  $otherHeaders
	 * @param   bool   $endRequest
	 *
	 * @return void
	 */
	public function respond($includeData = true, $otherHeaders = [], $endRequest = true)
	{
		System\Http::render(
			$this->getCode(),
			$this->render($includeData),
			'application/json',
			$otherHeaders,
			$endRequest
		);
	}
}
