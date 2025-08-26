<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics\Telemetry;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.Telemetry.AnalyzerTelemetryInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains telemetry info for a specific analyzer, such as count of registered actions, the total execution time, etc.
 */
class AnalyzerTelemetryInfo
{
    /**
     * @var int
     * Count of registered compilation start actions.
     */
    public $CompilationStartActionsCount;

    /**
     * @var int
     * Count of registered compilation end actions.
     */
    public $CompilationEndActionsCount;

    /**
     * @var int
     * Count of registered compilation actions.
     */
    public $CompilationActionsCount;

    /**
     * @var int
     * Count of registered syntax tree actions.
     */
    public $SyntaxTreeActionsCount;

    /**
     * @var int
     * Count of registered semantic model actions.
     */
    public $SemanticModelActionsCount;

    /**
     * @var int
     * Count of registered symbol actions.
     */
    public $SymbolActionsCount;

    /**
     * @var int
     * Count of registered symbol start actions.
     */
    public $SymbolStartActionsCount;

    /**
     * @var int
     * Count of registered symbol end actions.
     */
    public $SymbolEndActionsCount;

    /**
     * @var int
     * Count of registered syntax node actions.
     */
    public $SyntaxNodeActionsCount;

    /**
     * @var int
     * Count of registered code block start actions.
     */
    public $CodeBlockStartActionsCount;

    /**
     * @var int
     * Count of registered code block end actions.
     */
    public $CodeBlockEndActionsCount;

    /**
     * @var int
     * Count of registered code block actions.
     */
    public $CodeBlockActionsCount;

    /**
     * @var int
     * Count of registered operation actions.
     */
    public $OperationActionsCount;

    /**
     * @var int
     * Count of registered operation block start actions.
     */
    public $OperationBlockStartActionsCount;

    /**
     * @var int
     * Count of registered operation block end actions.
     */
    public $OperationBlockEndActionsCount;

    /**
     * @var int
     * Count of registered operation block actions.
     */
    public $OperationBlockActionsCount;

    /**
     * @var int
     * Count of registered suppression actions. This is the same as count of s as each suppressor has a single suppression action, i.e. .
     */
    public $SuppressionActionsCount;

    /**
     * @var \System\TimeSpan
     * Total execution time.
     */
    public $ExecutionTime;

    /**
     * @var bool
     * Gets a value indicating whether the analyzer supports concurrent execution.
     */
    public $Concurrent;

}
