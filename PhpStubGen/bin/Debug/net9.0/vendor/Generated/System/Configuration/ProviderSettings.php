<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ProviderSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the configuration elements associated with a provider.
 */
class ProviderSettings extends \System\Configuration\ConfigurationElement
{
    /**
     * @var string
     * Gets or sets the name of the provider configured by this class.
     */
    public $Name;

    /**
     * @var string
     * Gets or sets the type of the provider configured by this class.
     */
    public $Type;

    /**
     * @var \System\Collections\Specialized\NameValueCollection
     * Gets a collection of user-defined parameters for the provider.
     */
    public $Parameters;

}
