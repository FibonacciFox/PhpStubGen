<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.CompilerInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the configuration settings of a language provider. This class cannot be inherited.
 */
class CompilerInfo
{
    /**
     * @var \System\Type
     * Gets the type of the configured  implementation.
     */
    public $CodeDomProviderType;

    /**
     * @var bool
     * Returns a value indicating whether the language provider implementation is configured on the computer.
     */
    public $IsCodeDomProviderTypeValid;

    /**
     * Gets the language names supported by the language provider.
     * @return array An array of language names supported by the language provider.
     */
    public function GetLanguages() {}

    /**
     * Returns the file name extensions supported by the language provider.
     * @return array An array of file name extensions supported by the language provider.
     */
    public function GetExtensions() {}

    /**
     * Returns a  instance for the current language provider settings.
     * @return \System\CodeDom\Compiler\CodeDomProvider A CodeDOM provider associated with the language provider configuration.
     */
    public function CreateProvider() {}

    /**
     * Gets the configured compiler settings for the language provider implementation.
     * @return \System\CodeDom\Compiler\CompilerParameters A read-only  instance that contains the compiler options and settings configured for the language provider.
     */
    public function CreateDefaultCompilerParameters() {}

    /**
     * Returns the hash code for the current instance.
     * @return int A 32-bit signed integer hash code for the current  instance, suitable for use in hashing algorithms and data structures such as a hash table.
     */
    public function GetHashCode() {}

    /**
     * Determines whether the specified object represents the same language provider and compiler settings as the current .
     * @param \System\Object $o The object to compare with the current .
     * @return bool if  is a  object and its value is the same as this instance; otherwise, .
     */
    public function Equals($o) {}

}
