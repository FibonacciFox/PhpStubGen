<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.MetadataReaderExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class MetadataReaderExtensions
{
    /**
     * @method \System\Reflection\Metadata\BlobHandle GetNextHandle(\System\Reflection\Metadata\MetadataReader $reader, \System\Reflection\Metadata\BlobHandle $handle)
     * @method \System\Reflection\Metadata\StringHandle GetNextHandle(\System\Reflection\Metadata\MetadataReader $reader, \System\Reflection\Metadata\StringHandle $handle)
     */
    /**
     * @param \System\Reflection\Metadata\MetadataReader $reader
     * @param \System\Reflection\Metadata\Ecma335\TableIndex $tableIndex
     * @return int
     */
    public static function GetTableRowCount($reader, $tableIndex) {}

    /**
     * @param \System\Reflection\Metadata\MetadataReader $reader
     * @param \System\Reflection\Metadata\Ecma335\TableIndex $tableIndex
     * @return int
     */
    public static function GetTableRowSize($reader, $tableIndex) {}

    /**
     * @param \System\Reflection\Metadata\MetadataReader $reader
     * @param \System\Reflection\Metadata\Ecma335\TableIndex $tableIndex
     * @return int
     */
    public static function GetTableMetadataOffset($reader, $tableIndex) {}

    /**
     * @param \System\Reflection\Metadata\MetadataReader $reader
     * @param \System\Reflection\Metadata\Ecma335\HeapIndex $heapIndex
     * @return int
     */
    public static function GetHeapSize($reader, $heapIndex) {}

    /**
     * @param \System\Reflection\Metadata\MetadataReader $reader
     * @param \System\Reflection\Metadata\Ecma335\HeapIndex $heapIndex
     * @return int
     */
    public static function GetHeapMetadataOffset($reader, $heapIndex) {}

    /**
     * @param \System\Reflection\Metadata\MetadataReader $reader
     * @param \System\Reflection\Metadata\UserStringHandle $handle
     * @return \System\Reflection\Metadata\UserStringHandle
     */
    public static function GetNextHandle($reader, $handle) {}

    /**
     * @param \System\Reflection\Metadata\MetadataReader $reader
     * @param \System\Reflection\Metadata\EntityHandle $typeHandle
     * @param int $rawTypeKind
     * @return \System\Reflection\Metadata\SignatureTypeKind
     */
    public static function ResolveSignatureTypeKind($reader, $typeHandle, $rawTypeKind) {}

}
