<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonContainerAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Instructs the  how to serialize the object.
 */
abstract class JsonContainerAttribute extends \System\Attribute
{
    /**
     * @var string
     * Gets or sets the id.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the title.
     */
    public $Title;

    /**
     * @var string
     * Gets or sets the description.
     */
    public $Description;

    /**
     * @var \System\Type
     * Gets or sets the collection's items converter.
     */
    public $ItemConverterType;

    /**
     * @var array
     * The parameter list to use when constructing the  described by . If null, the default constructor is used. When non-null, there must be a constructor defined in the  that exactly matches the number, order, and type of these parameters.
     */
    public $ItemConverterParameters;

    /**
     * @var \System\Type
     * Gets or sets the  of the .
     */
    public $NamingStrategyType;

    /**
     * @var array
     * The parameter list to use when constructing the  described by . If null, the default constructor is used. When non-null, there must be a constructor defined in the  that exactly matches the number, order, and type of these parameters.
     */
    public $NamingStrategyParameters;

    /**
     * @var bool
     * Gets or sets a value that indicates whether to preserve object references.
     */
    public $IsReference;

    /**
     * @var bool
     * Gets or sets a value that indicates whether to preserve collection's items references.
     */
    public $ItemIsReference;

    /**
     * @var \Newtonsoft\Json\ReferenceLoopHandling
     * Gets or sets the reference loop handling used when serializing the collection's items.
     */
    public $ItemReferenceLoopHandling;

    /**
     * @var \Newtonsoft\Json\TypeNameHandling
     * Gets or sets the type name handling used when serializing the collection's items.
     */
    public $ItemTypeNameHandling;

}
