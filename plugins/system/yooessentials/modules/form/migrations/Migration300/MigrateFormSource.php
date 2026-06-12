<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Migration\Migration300;

use function YOOtheme\app;
use YOOtheme\Builder;
use ZOOlanders\YOOessentials\Migration\AbstractMigration;
use ZOOlanders\YOOessentials\Migration\MigrationInterface;
use ZOOlanders\YOOessentials\Migration\Migration230Helper;

class MigrateFormSource extends AbstractMigration implements MigrationInterface
{
    public const VERSION = '3.0.0-beta.14';

    public function migrateNode(object $node, array $params): void
    {
        if ($node->type !== 'yooessentials_form' || !isset($node->formid)) {
            return;
        }

        /** @var Builder $builder */
        $builder = app(Builder::class);

        $controls = $this->getFormControls($node, $builder);
        $controlTypeMap = array_column($controls, 'type', 'control_name');

        foreach ((array) ($node->props['form_actions'] ?? []) as $action) {
            Migration230Helper::iterateNodeSources($action, function ($source) use ($controlTypeMap) {
                if (!isset($source->name)) {
                    return;
                }

                $type = $controlTypeMap[$source->name] ?? null;

                if (in_array($type, ['yooessentials_form_select', 'yooessentials_form_radio', 'yooessentials_form_checkbox', 'yooessentials_form_upload'], true)) {
                    $source->name = "{$source->name}.value";
                }
            });
        }
    }

    public function getFormControls(object $node, Builder $builder): array
    {
        return array_reduce(
            $node->children ?? [],
            function ($carry, $node) use ($builder) {
                $type = $builder->getType($node->type);

                if (!$type) {
                    return $carry;
                }

                if ($type->submittable ?? false) {
                    $carry[] = array_merge(['type' => $node->type], (array) ($node->props ?? []));
                }

                if (!empty($node->children)) {
                    $carry = array_merge($carry, $this->getFormControls($node, $builder));
                }

                return $carry;
            },
            []
        );
    }
}
