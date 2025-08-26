<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.CommandLineReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes a command line metadata reference (assembly or netmodule) specification.
 */
class CommandLineReference extends \System\ValueType
{
    /**
     * @var string
     * Metadata file path or an assembly display name.
     */
    public $Reference;

    /**
     * @var \Microsoft\CodeAnalysis\MetadataReferenceProperties
     * Metadata reference properties.
     */
    public $Properties;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\CommandLineReference $other)
     */
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
