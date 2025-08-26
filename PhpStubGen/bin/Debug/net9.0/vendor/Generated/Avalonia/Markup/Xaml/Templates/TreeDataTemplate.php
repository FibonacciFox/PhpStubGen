<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml\Templates;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.Templates.TreeDataTemplate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TreeDataTemplate implements \Avalonia\Controls\Templates\ITreeDataTemplate, \Avalonia\Controls\Templates\ITypedDataTemplate
{
    /**
     * @var \System\Type
     */
    public $DataType;

    /**
     * @var \System\Object
     */
    public $Content;

    /**
     * @var \Avalonia\Data\BindingBase
     */
    public $ItemsSource;

    /**
     * @param \System\Object $data
     * @return bool
     */
    public function Match($data) {}

    /**
     * @param \System\Object $item
     * @return \Avalonia\Data\InstancedBinding
     */
    public function ItemsSelector($item) {}

    /**
     * @param \System\Object $data
     * @return \Avalonia\Controls\Control
     */
    public function Build($data) {}

    /**
     * @return \System\Type
     */
    public function get_DataType() {}

}
