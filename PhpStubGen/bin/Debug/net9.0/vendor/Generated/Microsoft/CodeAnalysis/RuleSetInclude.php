<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.RuleSetInclude
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a Include tag in a RuleSet file.
 */
class RuleSetInclude
{
    /**
     * @var string
     * The path of the included file.
     */
    public $IncludePath;

    /**
     * @var \Microsoft\CodeAnalysis\ReportDiagnostic
     * The effective action to apply on this included ruleset.
     */
    public $Action;

    /**
     * Gets the RuleSet associated with this ruleset include
     * @param \Microsoft\CodeAnalysis\RuleSet $parent The parent of this ruleset include
     * @return \Microsoft\CodeAnalysis\RuleSet
     */
    public function LoadRuleSet($parent) {}

}
