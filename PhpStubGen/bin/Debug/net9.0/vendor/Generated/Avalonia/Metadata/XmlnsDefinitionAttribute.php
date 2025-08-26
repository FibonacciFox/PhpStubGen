<?php
declare(strict_types=1);

namespace Avalonia\Metadata;

/**
 * Stub generated from .NET type Avalonia.Metadata.XmlnsDefinitionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Maps an XML namespace to a CLR namespace for use in XAML.
 */
class XmlnsDefinitionAttribute extends \System\Attribute
{
    /**
     * @var string
     * Gets or sets the URL of the XML namespace.
     */
    public $XmlNamespace;

    /**
     * @var string
     * Gets or sets the CLR namespace.
     */
    public $ClrNamespace;

}
