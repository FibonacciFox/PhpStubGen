<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.MetadataReaderProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MetadataReaderProvider implements \System\IDisposable
{
    /**
     * @param \System\IO\Stream $stream
     * @param \System\Reflection\Metadata\MetadataStreamOptions $options
     * @param int $size
     * @return \System\Reflection\Metadata\MetadataReaderProvider
     */
    public static function FromPortablePdbStream($stream, $options = null, $size = null) {}

    /**
     * @param \System\IO\Stream $stream
     * @param \System\Reflection\Metadata\MetadataStreamOptions $options
     * @param int $size
     * @return \System\Reflection\Metadata\MetadataReaderProvider
     */
    public static function FromMetadataStream($stream, $options = null, $size = null) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Reflection\Metadata\MetadataReaderOptions $options
     * @param \System\Reflection\Metadata\MetadataStringDecoder $utf8Decoder
     * @return \System\Reflection\Metadata\MetadataReader
     */
    public function GetMetadataReader($options = null, $utf8Decoder = null) {}

}
