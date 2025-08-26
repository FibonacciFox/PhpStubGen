<?php
declare(strict_types=1);

/**
 * Stub generated from .NET type Interop.Advapi32.MARSHALLED_UNICODE_STRING.Marshaller
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Marshaller
{
    /**
     * @param \Interop\Advapi32\MARSHALLED_UNICODE_STRING $managed
     * @return \Interop\Advapi32\MARSHALLED_UNICODE_STRING\Marshaller\Native
     */
    public static function ConvertToUnmanaged($managed) {}

    /**
     * @param \Interop\Advapi32\MARSHALLED_UNICODE_STRING\Marshaller\Native $native
     * @return void
     */
    public static function Free($native) {}

}
