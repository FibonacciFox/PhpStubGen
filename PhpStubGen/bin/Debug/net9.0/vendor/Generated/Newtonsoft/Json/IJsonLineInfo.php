<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.IJsonLineInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides an interface to enable a class to return line and position information.
 */
interface IJsonLineInfo
{
    /**
     * @property int $LineNumber Gets the current line number.
     * @property int $LinePosition Gets the current line position.
     */
    /**
     * Gets a value indicating whether the class can return line information.
     * @return bool true if  and  can be provided; otherwise, false.
     */
    public function HasLineInfo();

}
