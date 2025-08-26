<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.BindingChainException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An exception returned through  signaling that a requested binding expression could not be evaluated because of an error in one of the links of the binding chain.
 */
class BindingChainException extends \System\Exception
{
    /**
     * @var string
     * Gets the expression that could not be evaluated.
     */
    public $Expression;

    /**
     * @var string
     * Gets the point in the expression at which the error occurred.
     */
    public $ExpressionErrorPoint;

    /**
     * @var string
     */
    public $Message;

}
