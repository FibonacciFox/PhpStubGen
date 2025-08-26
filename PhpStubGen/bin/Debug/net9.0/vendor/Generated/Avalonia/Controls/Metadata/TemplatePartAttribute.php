<?php
declare(strict_types=1);

namespace Avalonia\Controls\Metadata;

/**
 * Stub generated from .NET type Avalonia.Controls.Metadata.TemplatePartAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a control template part referenced by name in code. Template part names should begin with the "PART_" prefix.
 */
class TemplatePartAttribute extends \System\Attribute
{
    /**
     * @var string
     * Gets or sets the part name used by the class to identify a required element in the style. Template part names should begin with the "PART_" prefix.
     */
    public $Name;

    /**
     * @var \System\Type
     * Gets or sets the type of the element that should be used as a part with name specified in .
     */
    public $Type;

    /**
     * @var bool
     * Gets or sets a value indicating whether the template part is mandatory to be present in the template.
     */
    public $IsRequired;

}
