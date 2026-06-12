<?php
/**
 * Project:                 4SEF
 *
 * @package                 4SEF
 * @copyright               Copyright Weeblr llc - 2022 -2026
 * @author                  Yannick Gaultier - Weeblr llc
 * @license                 GNU General Public License version 3; see LICENSE.md
 * @version                 @build_version_full_build@
 *
 * 2026-05-30
 */

namespace Weeblr\Wblib\Forsef\System;

use Weeblr\Wblib\Forsef\Wb;
use Weeblr\Wblib\Forsef\Api;
use Weeblr\Wblib\Forsef\Base;
use Weeblr\Wblib\Forsef\System;
use Weeblr\Wblib\Forsef\Joomla\StringHelper\StringHelper;

// Security check to ensure this file is being included by a parent file.
defined('_JEXEC') || defined('WBLIB_Forsef_ROOT_PATH') || die;

/**
 * Class Config
 *
 * Proxy for the platform-suppplied configuration object
 *
 * @package Weeblr\Wblib\Forsef\System
 *
 */
class Subs extends Base\Base
{
	public const ENDPOINT     = 'https://api.weeblr.com/';
	public const DEV_ENDPOINT = 'https://dev.weeblr.org/_projects/products/platforms/weeblrcom/';
	public const REQUEST      = 'index.php?nolangfilter=1&format=raw&_wblapi=/forweeblr/v1/subs/{{scope}}/{{action}}';

	public const REQUEST_TIMEOUT = 180;
	public const CACHE_TIME      = 60; // minutes

	/**
	 * @param string $accessKey
	 * @param string $scope
	 * @param string $action
	 * @param bool   $forceRefresh
	 * @return array|mixed
	 */
	public function list($accessKey, $scope, $action, $forceRefresh = false)
	{
		return $this->doCheck($accessKey, $scope, $action, true /* list */, $forceRefresh);
	}

	/**
	 * @param string $accessKey
	 * @param string $scope
	 * @param string $action
	 * @param bool   $forceRefresh
	 * @return array|mixed
	 */
	public function check($accessKey, $scope, $action, $forceRefresh = false)
	{
		return $this->doCheck($accessKey, $scope, $action, false /* list */, $forceRefresh);
	}

	/**
	 * @param string $accessKey
	 * @param string $scope
	 * @param string $action
	 * @param bool   $list
	 * @param bool   $forceRefresh
	 * @return array|mixed
	 */
	public function doCheck($accessKey, $scope, $action, $list = false, $forceRefresh = false)
	{
		$cache = $this->platform->getCache(
			'callback',
			[
				'defaultgroup' => 'weeblr_subs_' . ($list ? 'list' : 'check') . '_' . \sha1($accessKey . $scope . $action),
				'lifetime'     => self::CACHE_TIME,
				'caching'      => 1
			]
		);

		if ($forceRefresh)
		{
			$cache->clean();
		}

		$result = $cache->get(
			function () use ($accessKey, $scope, $action, $list)
			{
				return $this->makeServiceCall(
					$accessKey,
					$scope,
					$action,
					$list
				);
			}
		);

		if (Wb\arrayIsTruthy($result, 'data'))
		{
			return $result;
		}

		return new Api\Error(
			Wb\arrayGet($result, ['errors', 'details'], 'backendComm.errorLoadingDataFromServer'),
			Wb\arrayGet($result, ['errors', 'code'], System\Http::RETURN_INTERNAL_ERROR)
		);
	}

	public function makeServiceCall($accessKey, $scope, $action, $list = false)
	{
		$httpClient = $this->getHttpClient(
			$this->factory->getA(Api\Helper::class)
						  ->buildRequestSignatureHeaders(
							  $accessKey,
							  []
						  )
		);

		$endpoint = System\Version::isDevVersion()
			? self::DEV_ENDPOINT
			: self::ENDPOINT;

		$request = \str_replace(
			[
				'{{scope}}',
				'{{action}}'
			],
			[
				$scope,
				$action
			],
			self::REQUEST
		);

		$response = $httpClient->get(
			$endpoint . $request . '&list=' . ($list ? 1 : 0),
			[
				'Content-Type' => 'application/json'
			]
		);

		$body       = $response->body;
		$parsedBody = [];
		if (!empty($body))
		{
			$parsedBody = \json_decode($body, true);
		}

		return $parsedBody;
	}

	/**
	 * Builds a configured HTTP client.
	 *
	 * @param array $headers
	 *
	 * @return HTTPClient
	 */
	private function getHttpClient($headers)
	{
		$curlConfig = [
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1
		];

		$headers = \array_merge(
			[
				'Content-Type' => 'application/json'
			],
			$headers
		);

		return $this->platform->getHttpClient(
			[
				'follow_location' => false,
				'timeout'         => self::REQUEST_TIMEOUT,
				'userAgent'       => 'Weeblr',
				'headers'         => $headers,
				'transport'       => [
					'curl' => $curlConfig
				]
			]
		);
	}
}