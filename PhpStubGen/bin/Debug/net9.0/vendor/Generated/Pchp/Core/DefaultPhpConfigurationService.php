<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Context.DefaultPhpConfigurationService
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DefaultPhpConfigurationService implements \Pchp\Core\IPhpConfigurationService
{
    /**
     * @var \Pchp\Core\PhpCoreConfiguration
     */
    public $Core;

    /**
     * @var \Pchp\Core\IPhpConfigurationService
     */
    public $Parent;

    /**
     * @return \Pchp\Core\IPhpConfigurationService
     */
    public function get_Parent() {}

    /**
     * @return \Pchp\Core\PhpCoreConfiguration
     */
    public function get_Core() {}

}
