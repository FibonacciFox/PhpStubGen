<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.RuleSet
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a set of rules as specified in a ruleset file.
 */
class RuleSet
{
    /**
     * @var string
     * The file path of the ruleset file.
     */
    public $FilePath;

    /**
     * @var \Microsoft\CodeAnalysis\ReportDiagnostic
     * The global option specified by the IncludeAll tag.
     */
    public $GeneralDiagnosticOption;

    /**
     * Create a RuleSet with a global effective action applied on it.
     * @param \Microsoft\CodeAnalysis\ReportDiagnostic $action
     * @return \Microsoft\CodeAnalysis\RuleSet
     */
    public function WithEffectiveAction($action) {}

    /**
     * Load the ruleset from the specified file. This ruleset will contain all the rules resolved from the includes specified in the ruleset file as well. See also: .
     * @param string $filePath
     * @return \Microsoft\CodeAnalysis\RuleSet A ruleset that contains resolved rules or null if there were errors.
     */
    public static function LoadEffectiveRuleSetFromFile($filePath) {}

}
