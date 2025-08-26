<?php
declare(strict_types=1);

namespace System;

/**
 * Stub generated from .NET type System.IServiceProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IServiceProvider
{
    /**
     * @param \System\Type $serviceType
     * @return \System\Object
     */
    public function GetService($serviceType);

}
