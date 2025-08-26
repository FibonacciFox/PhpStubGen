<?php
declare(strict_types=1);

namespace Tmds\DBus\Protocol;

/**
 * Stub generated from .NET type Tmds.DBus.Protocol.ActionException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ActionException
{
    /**
     * @param \System\Exception $exception
     * @return bool
     */
    public static function IsObserverDisposed($exception) {}

    /**
     * @param \System\Exception $exception
     * @return bool
     */
    public static function IsConnectionDisposed($exception) {}

    /**
     * @param \System\Exception $exception
     * @return bool
     */
    public static function IsDisposed($exception) {}

}
