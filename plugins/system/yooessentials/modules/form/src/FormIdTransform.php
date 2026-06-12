<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

class FormIdTransform
{
    private const SUFFIX_LENGTH = 8;

    public function __invoke(object $node, array &$params): void
    {
        if (($params['context'] ?? null) !== 'render') {
            return;
        }

        if (empty($params['parent'])) {
            $params['ye-form-id'] = 'root';
        } else {
            $prefix = empty($params['ye-form-id']) ? 'root-' : "{$params['ye-form-id']}-";
            $params['ye-form-id'] = $prefix . ($params['i'] ?? 0);
        }

        if ($node->type !== 'yooessentials_form' || empty($node->formid)) {
            return;
        }

        $baseId = preg_replace('/-[a-f0-9]{8}$/', '', (string) $node->formid) ?: (string) $node->formid;
        $suffix = substr(hash('crc32b', $params['ye-form-id'] ?? 'root'), 0, self::SUFFIX_LENGTH);

        $node->formid = "{$baseId}-{$suffix}";
    }
}
