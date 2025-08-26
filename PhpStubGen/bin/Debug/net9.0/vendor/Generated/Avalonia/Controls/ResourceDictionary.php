<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ResourceDictionary
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An indexed dictionary of resources.
 */
class ResourceDictionary extends \Avalonia\Controls\ResourceProvider implements \Avalonia\Controls\IResourceDictionary, \Avalonia\Controls\IThemeVariantProvider
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var bool
     */
    public $HasResources;

    /**
     * @param \System\Object $key
     * @param \System\Object $value
     * @return void
     */
    public function Add($key, $value) {}

    /**
     * @param \System\Object $key
     * @param \Avalonia\Controls\IDeferredContent $deferredContent
     * @return void
     */
    public function AddDeferred($key, $deferredContent) {}

    /**
     * @param \System\Object $key
     * @param \Avalonia\Controls\IDeferredContent $deferredContent
     * @return void
     */
    public function AddNotSharedDeferred($key, $deferredContent) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param \System\Object $key
     * @return bool
     */
    public function ContainsKey($key) {}

    /**
     * @param \System\Object $key
     * @return bool
     */
    public function Remove($key) {}

    /**
     * Ensures that the resource dictionary can hold up to  entries without any further expansion of its backing storage.
     * @param int $capacity
     * @return void
     */
    public function EnsureCapacity($capacity) {}

    /**
     * @return \Avalonia\Styling\ThemeVariant
     */
    public function get_Key() {}

    /**
     * @param \Avalonia\Styling\ThemeVariant $value
     * @return void
     */
    public function set_Key($value) {}

}
