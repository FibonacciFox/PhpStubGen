<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\W3C;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.W3C.W3CUtilities
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * W3C distributed tracing utilities.
 */
abstract class W3CUtilities
{
    /**
     * Generates random trace Id as per W3C Distributed tracing specification. https://github.com/w3c/distributed-tracing/blob/master/trace_context/HTTP_HEADER_FORMAT.md#trace-id
     * @return string Random 16 bytes array encoded as hex string
     */
    public static function GenerateTraceId() {}

}
