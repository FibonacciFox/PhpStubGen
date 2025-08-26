<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpCoreConfiguration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PhpCoreConfiguration implements \Pchp\Core\IPhpConfiguration
{
    /**
     * @var string
     */
    public $ExtensionName;

    /**
     * @var string
     * The order in which global will be added to $GLOBALS and $_REQUEST arrays. Can contain only a permutation of "EGPCS" string.
     */
    public $RegisteringOrder;

    /**
     * @var string
     * variables_order directive.
     */
    public $VariablesOrder;

    /**
     * @var \Pchp\Core\IPhpCallable
     * An exception handler for not handled program exceptions. Can be null to not handle exceptions.
     */
    public $UserExceptionHandler;

    /**
     * @var \Pchp\Core\IPhpCallable
     * An error handler
     */
    public $UserErrorHandler;

    /**
     * @var \Pchp\Core\PhpError
     */
    public $UserErrorTypes;

    /**
     * @var bool
     * Whether to throw startup errors.
     */
    public $DisplayStartupErrors;

    /**
     * @return \Pchp\Core\IPhpConfiguration
     */
    public function Copy() {}

    /**
     * Checks whether a specified value is global valid variables registering order.
     * @param string $value The value.
     * @return bool Whether  contains a permutation of "EGPCS".
     */
    public static function ValidateRegisteringOrder($value) {}

    /**
     * @return string
     */
    public function get_ExtensionName() {}

}
