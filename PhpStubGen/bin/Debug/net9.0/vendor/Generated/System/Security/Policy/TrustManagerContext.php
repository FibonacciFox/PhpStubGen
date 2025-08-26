<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.TrustManagerContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the context for the trust manager to consider when making the decision to run an application, and when setting up the security on a new  in which to run an application.
 */
class TrustManagerContext
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the application security manager should ignore any persisted decisions and call the trust manager.
     */
    public $IgnorePersistedDecision;

    /**
     * @var bool
     * Gets or sets a value indicating whether the trust manager should cache state for this application, to facilitate future requests to determine application trust.
     */
    public $KeepAlive;

    /**
     * @var bool
     * Gets or sets a value indicating whether the trust manager should prompt the user for trust decisions.
     */
    public $NoPrompt;

    /**
     * @var bool
     * Gets or sets a value indicating whether the user's response to the consent dialog should be persisted.
     */
    public $Persist;

    /**
     * @var \System\Security\Policy\TrustManagerUIContext
     * Gets or sets the type of user interface the trust manager should display.
     */
    public $UIContext;

    /**
     * @var \System\ApplicationIdentity
     * Gets or sets the identity of the previous application identity.
     */
    public $PreviousApplicationIdentity;

}
