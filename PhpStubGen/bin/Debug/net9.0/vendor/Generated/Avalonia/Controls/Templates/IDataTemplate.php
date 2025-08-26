<?php
declare(strict_types=1);

namespace Avalonia\Controls\Templates;

/**
 * Stub generated from .NET type Avalonia.Controls.Templates.IDataTemplate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface representing a template used to build a control for a piece of data.
 */
interface IDataTemplate
{
    /**
     * Checks to see if this data template matches the specified data.
     * @param \System\Object $data The data.
     * @return bool True if the data template can build a control for the data, otherwise false.
     */
    public function Match($data);

}
