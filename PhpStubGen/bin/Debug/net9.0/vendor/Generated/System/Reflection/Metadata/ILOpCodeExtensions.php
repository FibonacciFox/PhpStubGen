<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.ILOpCodeExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ILOpCodeExtensions
{
    /**
     * @param \System\Reflection\Metadata\ILOpCode $opCode
     * @return bool
     */
    public static function IsBranch($opCode) {}

    /**
     * @param \System\Reflection\Metadata\ILOpCode $opCode
     * @return int
     */
    public static function GetBranchOperandSize($opCode) {}

    /**
     * @param \System\Reflection\Metadata\ILOpCode $opCode
     * @return \System\Reflection\Metadata\ILOpCode
     */
    public static function GetShortBranch($opCode) {}

    /**
     * @param \System\Reflection\Metadata\ILOpCode $opCode
     * @return \System\Reflection\Metadata\ILOpCode
     */
    public static function GetLongBranch($opCode) {}

}
