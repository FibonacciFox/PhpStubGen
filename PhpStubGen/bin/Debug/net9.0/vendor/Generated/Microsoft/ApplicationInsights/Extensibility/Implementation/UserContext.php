<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.UserContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates information about a user using an application.
 */
class UserContext
{
    /**
     * @var string
     * Gets or sets the ID of user accessing the application.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the ID of an application-defined account associated with the user.
     */
    public $AccountId;

    /**
     * @var string
     * Gets or sets the UserAgent of an application-defined account associated with the user.
     */
    public $UserAgent;

    /**
     * @var string
     * Gets or sets the authenticated user id. Authenticated user id should be a persistent string that uniquely represents each authenticated user in the application or service.
     */
    public $AuthenticatedUserId;

}
