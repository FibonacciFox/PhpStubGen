<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml\Templates;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.Templates.DataTemplate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DataTemplate implements \Avalonia\Controls\Templates\IRecyclingDataTemplate, \Avalonia\Controls\Templates\ITypedDataTemplate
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
     * @method \Avalonia\Controls\Control Build(\System\Object $data, \Avalonia\Controls\Control $existing)
     */
    /**
     * @param \System\Object $data
     * @return bool
     */
    public function Match($data) {}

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
