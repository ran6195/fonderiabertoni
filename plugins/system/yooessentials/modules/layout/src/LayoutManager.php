<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Layout;

use ZOOlanders\YOOessentials\Storage\StorageService;

class LayoutManager
{
    /** @var Library\LayoutLibrary[] */
    protected array $libraries = [];

    public function __construct(protected StorageService $storages)
    {
    }

    public function setLibraries(array $libraries): self
    {
        $libraries = array_filter(
            array_map(function (array $data) {
                $library = new Library\LayoutLibrary($data);

                $storageId = $data['storage'] ?? null;
                if (!$storageId) {
                    return $library;
                }

                $storage = $this->storages->storage($storageId);
                if (!$storage) {
                    return null;
                }

                return $library->onStorage($storage);
            }, $libraries)
        );

        $this->libraries = array_column($libraries, null, 'id');

        return $this;
    }

    public function library(string $id): ?Library\LayoutLibrary
    {
        return $this->libraries[$id] ?? null;
    }

    public function libraries(?string $storageId = null): array
    {
        if ($storageId === null) {
            return $this->libraries;
        }

        return array_filter($this->libraries, fn (Library\LayoutLibrary $library) => $library->storage() && $library->storage()->id() === $storageId);
    }
}
