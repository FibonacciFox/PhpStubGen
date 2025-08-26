<?php
declare(strict_types=1);

namespace Avalonia\Controls\Templates;

/**
 * Stub generated from .NET type Avalonia.Controls.Templates.DataTemplateExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extension methods for working with s.
 */
abstract class DataTemplateExtensions
{
    /**
     * Find a data template that matches a piece of data.
     * @param \Avalonia\Controls\Control $control The control searching for the data template.
     * @param \System\Object $data The data.
     * @param \Avalonia\Controls\Templates\IDataTemplate $primary An optional primary template that can will be tried before the DataTemplates in the tree are searched.
     * @return \Avalonia\Controls\Templates\IDataTemplate The data template or null if no matching data template was found.
     */
    public static function FindDataTemplate($control, $data, $primary = null) {}

}
