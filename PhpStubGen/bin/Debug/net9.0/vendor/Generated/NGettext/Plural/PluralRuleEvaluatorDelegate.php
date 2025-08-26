<?php
declare(strict_types=1);

namespace NGettext\Plural;

/**
 * Stub generated from .NET type NGettext.Plural.PluralRuleEvaluatorDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a plural rule evaluation delegate used in the DefaultPluralRule.
 */
class PluralRuleEvaluatorDelegate extends \System\MulticastDelegate
{
    /**
     * @param int $number
     * @return int
     */
    public function Invoke($number) {}

    /**
     * @param int $number
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($number, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return int
     */
    public function EndInvoke($result) {}

}
