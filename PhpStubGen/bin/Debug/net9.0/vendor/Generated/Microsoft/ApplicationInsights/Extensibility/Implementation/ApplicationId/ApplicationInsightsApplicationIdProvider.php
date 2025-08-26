<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation\ApplicationId;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.ApplicationId.ApplicationInsightsApplicationIdProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This  will query the Application Insights' Breeze endpoint to lookup an Application Id based on Instrumentation Key. This will cache lookup results to prevent repeat queries. This will rely on the  and  to record failed requests and block additional failing requests.
 */
class ApplicationInsightsApplicationIdProvider implements \Microsoft\ApplicationInsights\Extensibility\IApplicationIdProvider, \System\IDisposable
{
    /**
     * @var string
     * Gets or sets the endpoint that is to be used to get the Application Insights resource's profile (Application Id etc.). Default value is "https://dc.services.visualstudio.com/api/profiles/{0}/appId". If this is overwritten, MUST include the '{0}' for string replacement!
     */
    public $ProfileQueryEndpoint;

    /**
     * Disposes resources
     * @return void
     */
    public function Dispose() {}

}
