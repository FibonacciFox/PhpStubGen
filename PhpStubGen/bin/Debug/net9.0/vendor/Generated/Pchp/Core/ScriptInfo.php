<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Context.ScriptInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Script descriptor.
 */
class ScriptInfo extends \System\ValueType implements \Pchp\Core\Context\IScript
{
    /**
     * @var \Pchp\Core\Context\ScriptInfo
     * Undefined script.
     */
    public static $Empty;

    /**
     * @var bool
     * Whether the script is defined.
     */
    public $IsValid;

    /**
     * @param \System\Type $script
     * @return \Pchp\Core\Context\MainDelegate
     */
    public static function CreateMain($script) {}

    /**
     * Runs the script.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $locals
     * @param \System\Object $this
     * @param \System\RuntimeTypeHandle $self
     * @return \Pchp\Core\PhpValue
     */
    public function Evaluate($ctx, $locals, $this, $self = null) {}

}
