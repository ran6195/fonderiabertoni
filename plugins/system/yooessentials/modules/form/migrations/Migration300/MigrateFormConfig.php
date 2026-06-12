<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Migration\Migration300;

use ZOOlanders\YOOessentials\Migration\AbstractMigration;
use ZOOlanders\YOOessentials\Migration\MigrationInterface;

class MigrateFormConfig extends AbstractMigration implements MigrationInterface
{
    public const VERSION = '3.0.0-beta.1';

    public function migrateNode(object $node, array $params): void
    {
        if (!in_array($node->type, ['section', 'column', 'fragment'])) {
            return;
        }

        // skip if not a form area
        if (!isset($node->props['yooessentials_form'])) {
            return;
        }

        $config = (array) $node->props['yooessentials_form'];
        $isDisabledOrInvalid = !isset($config['state']) || (isset($config['state']) && $config['state'] === false);

        // skip if form is disabled or ancestor is a form already
        if ($isDisabledOrInvalid || $this->findClosestFormNode($node, $params)) {
            unset($node->formid);
            unset($node->props['yooessentials_form']);

            return;
        }

        if ($node->type === 'section') {
            $this->migrateSection($node);
        } elseif ($node->type === 'column') {
            $this->migrateColumn($node);
        } elseif ($node->type === 'fragment') {
            $this->migrate($node);
        }
    }

    // clone the section as form and place it as a child
    // of the section (creating a row and column wrapper for the form)
    private function migrateSection(object &$section)
    {
        $form = clone $section;
        $this->migrate($form, true);

        unset($form->name);
        unset($section->formid);
        unset($section->props['yooessentials_form']);

        $section->children = [
            (object) [
                'type' => 'row',
                'children' => [
                    (object) [
                        'type' => 'column',
                        'props' => [
                            'position_sticky_breakpoint' => 'm',
                            'image_position' => 'center-center'
                        ],
                        'children' => [
                            $form
                        ]
                    ],
                ]
            ]
        ];
    }

    // clone the column as form and place it as a child
    // of the column (creating a row and column as form children)
    private function migrateColumn(object &$column)
    {
        $form = clone $column;
        $this->migrate($form, true);

        unset($form->name);
        unset($column->formid);
        unset($column->props['yooessentials_form']);

        $form->children = [
            (object) [
                'type' => 'row',
                'children' => [
                    (object) [
                        'type' => 'column',
                        'props' => [
                            'position_sticky_breakpoint' => 'm',
                            'image_position' => 'center-center'
                        ],
                        'children' => $form->children
                    ],
                ]
            ]
        ];

        $column->children = [
            $form
        ];
    }

    private function migrate(object &$node, bool $isWrapped = false)
    {
        $node->type = 'yooessentials_form';
        $config = (array) $node->props['yooessentials_form'];

        if ($isWrapped) {
            $node->props = [];
        } else {
            unset($node->props['yooessentials_form']);
        }

        // migrate state to status
        if (isset($config['state'])) {
            if ($config['state'] === false) {
                $node->props['status'] = 'disabled';
            }
        }

        // migrate after_submit_actions to form_actions
        if (isset($config['after_submit_actions'])) {
            $node->props['form_actions'] = (array) $config['after_submit_actions'];

            // rename data action to alter
            foreach ($node->props['form_actions'] as &$action) {
                if ($action->type === 'data') {
                    $action->type = 'alter';
                }
            }
            unset($action);
        }

        // migrate form name as attribute
        if (isset($config['name']) && $isWrapped) {
            $node->props['attributes'] = 'name=' . $config['name'];
        } elseif (isset($config['name'])) {
            $node->props['attributes'] = $node->props['attributes'] ?? '';

            if (!empty($node->props['attributes'])) {
                $node->props['attributes'] .= "\n";
            }

            $node->props['attributes'] .= 'name=' . $config['name'];
        }

        // migrate form id and classes
        if (isset($config['id'])) {
            $node->props['id'] = $config['id'];
        }

        // migrate form class
        if (isset($config['class']) && $isWrapped) {
            $node->props['class'] = $config['class'];
        } elseif (isset($config['class'])) {
            $node->props['class'] = $node->props['class'] ?? '';

            if (!empty($node->props['class'])) {
                $node->props['class'] .= ' ';
            }

            $node->props['class'] .= $config['class'];
        }

        // migrate settings to form_settings_*
        foreach (['html5validation', 'reset_after_submit', 'errors_display_modal', 'errors_display_modal_content', 'errors_display_modal_center', 'action_url', 'action_method', 'override_action_url'] as $prop) {
            if (isset($config[$prop])) {
                $node->props['form_settings_' . $prop] = $config[$prop];
            }
        }

        // migrate form scripts_* to form_hooks_*
        foreach (['scripts_onsubmit', 'scripts_onsubmitted', 'scripts_onvalidationerror', 'scripts_onsubmissionerror', 'scripts_onfieldchange'] as $event) {
            if (isset($config[$event])) {
                $node->props['form_hooks_' . str_replace('scripts_', '', $event)] = $config[$event];
            }
        }

        $honeypot = $this->findChildByType($node, 'yooessentials_form_honeypot');

        if ($honeypot) {
            $node->props['form_settings_honeypot_enabled'] = true;

            $honeypot->props = (array) ($honeypot->props ?? []);
            foreach (['min_seconds', 'error_message'] as $prop) {
                if (isset($honeypot->props[$prop])) {
                    $node->props['form_settings_honeypot_' . $prop] = $honeypot->props[$prop];
                }
            }

            $honeypot->name = 'Deprecated Honeypot field (Must be removed manually)';
            $honeypot->props = [];
        }
    }

    protected function iterateChildren(object $node, callable $callback): void
    {
        if (!isset($node->children) || !is_array($node->children)) {
            return;
        }

        foreach ($node->children as &$child) {
            $callback($child, $node);
            $this->iterateChildren($child, $callback);
        }
    }

    protected function findChildByType(object $node, string $type): ?object
    {
        if (!isset($node->children) || !is_array($node->children)) {
            return null;
        }

        foreach ($node->children as $child) {
            if ($child->type === $type) {
                return $child;
            }

            $found = $this->findChildByType($child, $type);
            if ($found) {
                return $found;
            }
        }

        return null;
    }

    protected function findClosestFormNode(object $node, array $params): ?object
    {
        foreach ($params['path'] ?? [] as $ancestor) {
            if ($ancestor !== $node && $ancestor->type === 'yooessentials_form') {
                return $ancestor;
            }
        }

        return null;
    }
}
