<?php
declare(strict_types=1);

namespace System;

/**
 * Stub generated from .NET type System.IConvertible
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IConvertible
{
    /**
     * @return \System\TypeCode
     */
    public function GetTypeCode();

    /**
     * @param \System\IFormatProvider $provider
     * @return bool
     */
    public function ToBoolean($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return \System\Char
     */
    public function ToChar($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToSByte($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToByte($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToInt16($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToUInt16($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToInt32($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToUInt32($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToInt64($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToUInt64($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return float
     */
    public function ToSingle($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return float
     */
    public function ToDouble($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return float
     */
    public function ToDecimal($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return \System\DateTime
     */
    public function ToDateTime($provider);

    /**
     * @param \System\IFormatProvider $provider
     * @return string
     */
    public function ToString($provider);

    /**
     * @param \System\Type $conversionType
     * @param \System\IFormatProvider $provider
     * @return \System\Object
     */
    public function ToType($conversionType, $provider);

}
