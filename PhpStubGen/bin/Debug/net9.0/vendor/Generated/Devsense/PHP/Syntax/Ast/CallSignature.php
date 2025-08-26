<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.CallSignature
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CallSignature extends \System\ValueType
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\CallSignature
     */
    public static $Empty;

    /**
     * @var bool
     * Gets value indicating the object is treated like a conversion of the containing call to a Closure. Introduced in PHP 8.1: https://wiki.php.net/rfc/first_class_callable_syntax
     */
    public $IsCallableConvert;

    /**
     * @var bool
     * Gets value indicating the signature is empty.
     */
    public $IsEmpty;

    /**
     * @var array
     * List of actual parameters ( nodes).
     */
    public $Parameters;

    /**
     * @var \Devsense\PHP\Text\Span
     * Signature position including the parentheses.
     */
    public $Span;

    /**
     * Creates a special signature that is treated like a conversion of the containing call to a Closure. Introduced in PHP 8.1: https://wiki.php.net/rfc/first_class_callable_syntax
     * @param \Devsense\PHP\Text\Span $span Span of the ellipsis '...'.
     * @return array Single item list with parameter denoting it's a callable convert signature.
     */
    public static function CreateCallableConvert($span) {}

}
