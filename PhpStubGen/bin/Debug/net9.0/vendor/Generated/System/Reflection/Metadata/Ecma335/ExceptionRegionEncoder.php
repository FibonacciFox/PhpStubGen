<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.ExceptionRegionEncoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ExceptionRegionEncoder extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\BlobBuilder
     */
    public $Builder;

    /**
     * @var bool
     */
    public $HasSmallFormat;

    /**
     * @param int $exceptionRegionCount
     * @return bool
     */
    public static function IsSmallRegionCount($exceptionRegionCount) {}

    /**
     * @param int $startOffset
     * @param int $length
     * @return bool
     */
    public static function IsSmallExceptionRegion($startOffset, $length) {}

    /**
     * @param int $tryOffset
     * @param int $tryLength
     * @param int $handlerOffset
     * @param int $handlerLength
     * @return \System\Reflection\Metadata\Ecma335\ExceptionRegionEncoder
     */
    public function AddFinally($tryOffset, $tryLength, $handlerOffset, $handlerLength) {}

    /**
     * @param int $tryOffset
     * @param int $tryLength
     * @param int $handlerOffset
     * @param int $handlerLength
     * @return \System\Reflection\Metadata\Ecma335\ExceptionRegionEncoder
     */
    public function AddFault($tryOffset, $tryLength, $handlerOffset, $handlerLength) {}

    /**
     * @param int $tryOffset
     * @param int $tryLength
     * @param int $handlerOffset
     * @param int $handlerLength
     * @param \System\Reflection\Metadata\EntityHandle $catchType
     * @return \System\Reflection\Metadata\Ecma335\ExceptionRegionEncoder
     */
    public function AddCatch($tryOffset, $tryLength, $handlerOffset, $handlerLength, $catchType) {}

    /**
     * @param int $tryOffset
     * @param int $tryLength
     * @param int $handlerOffset
     * @param int $handlerLength
     * @param int $filterOffset
     * @return \System\Reflection\Metadata\Ecma335\ExceptionRegionEncoder
     */
    public function AddFilter($tryOffset, $tryLength, $handlerOffset, $handlerLength, $filterOffset) {}

    /**
     * @param \System\Reflection\Metadata\ExceptionRegionKind $kind
     * @param int $tryOffset
     * @param int $tryLength
     * @param int $handlerOffset
     * @param int $handlerLength
     * @param \System\Reflection\Metadata\EntityHandle $catchType
     * @param int $filterOffset
     * @return \System\Reflection\Metadata\Ecma335\ExceptionRegionEncoder
     */
    public function Add($kind, $tryOffset, $tryLength, $handlerOffset, $handlerLength, $catchType = null, $filterOffset = null) {}

}
