<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\XamlTypes;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.XamlTypes.Argument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an argument to a .
 */
class Argument implements \System\ComponentModel\ISupportInitialize
{
    /**
     * @var string
     * Name of the  this argument refers to.
     */
    public $Property;

    /**
     * @var bool
     * Tells if the  pointed to by  must be defined for the definition of the  owning this argument to make sense.
     */
    public $IsRequired;

    /**
     * @var string
     * The string used to separate this argument value from the parent  switch in the command line.
     */
    public $Separator;

    /**
     * See ISupportInitialize.
     * @return void
     */
    public function BeginInit() {}

    /**
     * See ISupportInitialize.
     * @return void
     */
    public function EndInit() {}

}
