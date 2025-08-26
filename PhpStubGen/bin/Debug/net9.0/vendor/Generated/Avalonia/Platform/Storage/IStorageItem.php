<?php
declare(strict_types=1);

namespace Avalonia\Platform\Storage;

/**
 * Stub generated from .NET type Avalonia.Platform.Storage.IStorageItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Manipulates storage items (files and folders) and their contents, and provides information about them
 */
interface IStorageItem extends \System\IDisposable
{
    /**
     * @property string $Name Gets the name of the item including the file name extension if there is one.
     * @property \System\Uri $Path Gets the file-system path of the item.
     * @property bool $CanBookmark Returns true is item can be bookmarked and reused later.
     */
    /**
     * Deletes the current storage item and it's contents
     * @return \System\Threading\Tasks\Task
     */
    public function DeleteAsync();

}
