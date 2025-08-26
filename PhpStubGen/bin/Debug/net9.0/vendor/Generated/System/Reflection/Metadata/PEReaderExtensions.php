<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.PEReaderExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PEReaderExtensions
{
    /**
     * @method \System\Reflection\Metadata\MetadataReader GetMetadataReader(\System\Reflection\PortableExecutable\PEReader $peReader, \System\Reflection\Metadata\MetadataReaderOptions $options)
     * @method \System\Reflection\Metadata\MetadataReader GetMetadataReader(\System\Reflection\PortableExecutable\PEReader $peReader, \System\Reflection\Metadata\MetadataReaderOptions $options, \System\Reflection\Metadata\MetadataStringDecoder $utf8Decoder)
     */
    /**
     * @param \System\Reflection\PortableExecutable\PEReader $peReader
     * @param int $relativeVirtualAddress
     * @return \System\Reflection\Metadata\MethodBodyBlock
     */
    public static function GetMethodBody($peReader, $relativeVirtualAddress) {}

    /**
     * @param \System\Reflection\PortableExecutable\PEReader $peReader
     * @return \System\Reflection\Metadata\MetadataReader
     */
    public static function GetMetadataReader($peReader) {}

}
