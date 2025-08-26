<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation\ApplicationId;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.ApplicationId.DictionaryApplicationIdProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Application Id Provider that holds a dictionary of Instrumentation Keys to Application Ids.
 */
class DictionaryApplicationIdProvider implements \Microsoft\ApplicationInsights\Extensibility\IApplicationIdProvider
{
    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\IApplicationIdProvider
     * Gets or sets an  to use to lookup an Instrumentation Key not found in the dictionary.
     */
    public $Next;

}
