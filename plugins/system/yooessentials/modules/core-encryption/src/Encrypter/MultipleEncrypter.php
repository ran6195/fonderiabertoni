<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Encryption\Encrypter;

use ZOOlanders\YOOessentials\Encryption\Encrypter;

class MultipleEncrypter implements Encrypter
{
    /**
     * @param Encrypter[] $encrypters
     */
    public function __construct(protected array $encrypters)
    {
    }

    public function encrypt($data, $serialize = true): string
    {
        $lastException = null;
        foreach ($this->encrypters as $encrypter) {
            try {
                $value = $encrypter->encrypt($data, $serialize);
                if (!$value) {
                    throw new \Exception('Could not encrypt data with encrypter ' . $encrypter::class);
                }

                return $value;
            } catch (\Throwable $e) {
                $lastException = $e;
            }
        }

        throw $lastException ?? new \RuntimeException('No encrypter available');
    }

    public function decrypt($data, $serialize = true)
    {
        foreach ($this->encrypters as $encrypter) {
            try {
                $value = $encrypter->decrypt($data, $serialize);

                // GenericEncrypter returns exactly `false` on HMAC/format failure.
                // Strict comparison preserves 0, null, and '' as valid decrypted values.
                // Note: storing PHP bool false through a GenericEncrypter-backed instance
                // is ambiguous because false is also the failure sentinel.
                if ($value === false) {
                    continue;
                }

                return $value;
            } catch (\Throwable $e) {
                // encrypter could not decrypt, try next
            }
        }

        return false;
    }
}
