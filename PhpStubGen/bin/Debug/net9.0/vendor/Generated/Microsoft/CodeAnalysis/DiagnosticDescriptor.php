<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.DiagnosticDescriptor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a description about a
 */
class DiagnosticDescriptor
{
    /**
     * @var string
     * An unique identifier for the diagnostic.
     */
    public $Id;

    /**
     * @var \Microsoft\CodeAnalysis\LocalizableString
     * A short localizable title describing the diagnostic.
     */
    public $Title;

    /**
     * @var \Microsoft\CodeAnalysis\LocalizableString
     * An optional longer localizable description for the diagnostic.
     */
    public $Description;

    /**
     * @var string
     * An optional hyperlink that provides more detailed information regarding the diagnostic.
     */
    public $HelpLinkUri;

    /**
     * @var \Microsoft\CodeAnalysis\LocalizableString
     * A localizable format message string, which can be passed as the first argument to  when creating the diagnostic message with this descriptor.
     */
    public $MessageFormat;

    /**
     * @var string
     * The category of the diagnostic (like Design, Naming etc.)
     */
    public $Category;

    /**
     * @var \Microsoft\CodeAnalysis\DiagnosticSeverity
     * The default severity of the diagnostic.
     */
    public $DefaultSeverity;

    /**
     * @var bool
     * Returns true if the diagnostic is enabled by default.
     */
    public $IsEnabledByDefault;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Microsoft\CodeAnalysis\DiagnosticDescriptor $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Gets the effective severity of diagnostics created based on this descriptor and the given .
     * @param \Microsoft\CodeAnalysis\CompilationOptions $compilationOptions Compilation options
     * @return \Microsoft\CodeAnalysis\ReportDiagnostic
     */
    public function GetEffectiveSeverity($compilationOptions) {}

}
