<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.PhpCompilationOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents various options that affect compilation, such as whether to emit an executable or a library, whether to optimize generated code, and so on.
 */
class PhpCompilationOptions extends \Microsoft\CodeAnalysis\CompilationOptions
{
    /**
     * @var string
     * Compilation root directory. All script paths will be emitted relatively to this path.
     */
    public $BaseDirectory;

    /**
     * @var string
     * A path where all the compiled scripts will be moved virtually. File "a/index.php" will be compiled into "/a/index.php"
     */
    public $SubDirectory;

    /**
     * @var string
     * Compilation root directory. All script paths will be emitted relatively to this path.
     */
    public $SdkDirectory;

    /**
     * @var string
     * What framework is the compiled assembly supposed to run on, e.g. .NETCoreApp,Version=v3.1.
     */
    public $TargetFramework;

    /**
     * @var bool
     * Whether to generate an embedded resource containing additional information about the source symbols. Used by runtime for reflection. Default is true.
     */
    public $EmbedSourceMetadata;

    /**
     * @var \Pchp\CodeAnalysis\PhpParseOptions
     * Source language options.
     */
    public $ParseOptions;

    /**
     * @var \System\Version
     * The compilation language version. Gets  or default language version if not specified.
     */
    public $LanguageVersion;

    /**
     * @var string
     * The file version string.
     */
    public $VersionString;

    /**
     * @var \Pchp\CodeAnalysis\PhpOptimizationLevel
     * The compilation optimization level.
     */
    public $OptimizationLevel;

    /**
     * @var \Microsoft\CodeAnalysis\NullableContextOptions
     * Global Nullable context options.
     */
    public $NullableContextOptions;

    /**
     * @var string
     */
    public $Language;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Microsoft\CodeAnalysis\OutputKind $kind
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithOutputKind($kind) {}

    /**
     * @param string $moduleName
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithModuleName($moduleName) {}

    /**
     * @param string $name
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithScriptClassName($name) {}

    /**
     * @param string $name
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithMainTypeName($name) {}

    /**
     * @param string $name
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithCryptoKeyContainer($name) {}

    /**
     * @param string $path
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithCryptoKeyFile($path) {}

    /**
     * @param \Microsoft\CodeAnalysis\OptimizationLevel $value
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithOptimizationLevel($value) {}

    /**
     * @param bool $enabled
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithOverflowChecks($enabled) {}

    /**
     * @param \Microsoft\CodeAnalysis\Platform $platform
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithPlatform($platform) {}

    /**
     * @param bool $publicSign
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithPublicSign($publicSign) {}

    /**
     * @param \Pchp\CodeAnalysis\PhpParseOptions $parseoptions
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithParseOptions($parseoptions) {}

    /**
     * @param \Microsoft\CodeAnalysis\ReportDiagnostic $value
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithGeneralDiagnosticOption($value) {}

    /**
     * @param bool $reportSuppressedDiagnostics
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithReportSuppressedDiagnostics($reportSuppressedDiagnostics) {}

    /**
     * @param int $warningLevel
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithWarningLevel($warningLevel) {}

    /**
     * @param bool $concurrentBuild
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithConcurrentBuild($concurrentBuild) {}

    /**
     * @param bool $deterministic
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithDeterministic($deterministic) {}

    /**
     * @param bool $debugPlusMode
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithDebugPlusMode($debugPlusMode) {}

    /**
     * @param \Microsoft\CodeAnalysis\MetadataImportOptions $value
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithMetadataImportOptions($value) {}

    /**
     * @param \Microsoft\CodeAnalysis\XmlReferenceResolver $resolver
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithXmlReferenceResolver($resolver) {}

    /**
     * @param \Microsoft\CodeAnalysis\SourceReferenceResolver $resolver
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithSourceReferenceResolver($resolver) {}

    /**
     * @param \Microsoft\CodeAnalysis\MetadataReferenceResolver $resolver
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithMetadataReferenceResolver($resolver) {}

    /**
     * @param \Microsoft\CodeAnalysis\AssemblyIdentityComparer $comparer
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithAssemblyIdentityComparer($comparer) {}

    /**
     * @param \Microsoft\CodeAnalysis\StrongNameProvider $provider
     * @return \Pchp\CodeAnalysis\PhpCompilationOptions
     */
    public function WithStrongNameProvider($provider) {}

    /**
     * @param \Pchp\CodeAnalysis\PhpCompilationOptions $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
