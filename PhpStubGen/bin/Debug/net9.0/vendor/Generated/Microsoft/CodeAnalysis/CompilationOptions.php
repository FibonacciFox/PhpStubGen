<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.CompilationOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents compilation options common to C# and VB.
 */
abstract class CompilationOptions
{
    /**
     * @var \Microsoft\CodeAnalysis\OutputKind
     * The kind of assembly generated when emitted.
     */
    public $OutputKind;

    /**
     * @var string
     * Name of the primary module, or null if a default name should be used.
     */
    public $ModuleName;

    /**
     * @var string
     * The full name of a global implicit class (script class). This class implicitly encapsulates top-level statements, type declarations, and member declarations. Could be a namespace qualified name.
     */
    public $ScriptClassName;

    /**
     * @var string
     * The full name of a type that declares static Main method. Must be a valid non-generic namespace-qualified name. Null if any static Main method is a candidate for an entry point.
     */
    public $MainTypeName;

    /**
     * @var string
     * The name of the file containing the public and private keys to use to generate strong name of the compilation assembly and to sign it.
     */
    public $CryptoKeyFile;

    /**
     * @var string
     * The CSP container containing the key with which to sign the output.
     */
    public $CryptoKeyContainer;

    /**
     * @var bool
     * Mark the compilation assembly as fully signed, but only sign with the public key.
     */
    public $PublicSign;

    /**
     * @var bool
     * Whether bounds checking on integer arithmetic is enforced by default or not.
     */
    public $CheckOverflow;

    /**
     * @var \Microsoft\CodeAnalysis\Platform
     * Specifies which version of the common language runtime (CLR) can run the assembly.
     */
    public $Platform;

    /**
     * @var \Microsoft\CodeAnalysis\OptimizationLevel
     * Specifies whether or not optimizations should be performed on the output IL. This is independent of whether or not PDB information is generated.
     */
    public $OptimizationLevel;

    /**
     * @var \Microsoft\CodeAnalysis\ReportDiagnostic
     * Global warning report option
     */
    public $GeneralDiagnosticOption;

    /**
     * @var int
     * Global warning level (from 0 to 4).
     */
    public $WarningLevel;

    /**
     * @var bool
     * Specifies whether building compilation may use multiple threads.
     */
    public $ConcurrentBuild;

    /**
     * @var bool
     * Specifies whether the compilation should be deterministic.
     */
    public $Deterministic;

    /**
     * @var \Microsoft\CodeAnalysis\MetadataImportOptions
     * Specifies whether to import members with accessibility other than public or protected by default. Default value is . The value specified is not going to affect correctness of analysis performed by compilers because all members needed for correctness are going to be imported regardless. This setting can force compilation to import members that it normally doesn't.
     */
    public $MetadataImportOptions;

    /**
     * @var bool
     * Whether diagnostics suppressed in source, i.e.  is true, should be reported.
     */
    public $ReportSuppressedDiagnostics;

    /**
     * @var \Microsoft\CodeAnalysis\MetadataReferenceResolver
     * Resolves paths to metadata references specified in source via #r directives. Null if the compilation can't contain references to metadata other than those explicitly passed to its factory (such as #r directives in sources).
     */
    public $MetadataReferenceResolver;

    /**
     * @var \Microsoft\CodeAnalysis\XmlReferenceResolver
     * Gets the resolver for resolving XML document references for the compilation. Null if the compilation is not allowed to contain XML file references, such as XML doc comment include tags and permission sets stored in an XML file.
     */
    public $XmlReferenceResolver;

    /**
     * @var \Microsoft\CodeAnalysis\SourceReferenceResolver
     * Gets the resolver for resolving source document references for the compilation. Null if the compilation is not allowed to contain source file references, such as #line pragmas and #load directives.
     */
    public $SourceReferenceResolver;

    /**
     * @var \Microsoft\CodeAnalysis\StrongNameProvider
     * Provides strong name and signature the source assembly. Null if assembly signing is not supported.
     */
    public $StrongNameProvider;

    /**
     * @var \Microsoft\CodeAnalysis\AssemblyIdentityComparer
     * Used to compare assembly identities. May implement unification and portability policies specific to the target platform. if not specified.
     */
    public $AssemblyIdentityComparer;

    /**
     * @var \Microsoft\CodeAnalysis\NullableContextOptions
     * Gets the default nullable context state in this compilation.
     */
    public $NullableContextOptions;

    /**
     * @var string
     * Gets the source language ("C#" or "Visual Basic").
     */
    public $Language;

    /**
     * Creates a new options instance with the specified general diagnostic option.
     * @param \Microsoft\CodeAnalysis\ReportDiagnostic $value
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithGeneralDiagnosticOption($value) {}

    /**
     * Creates a new options instance with the specified suppressed diagnostics reporting option.
     * @param bool $value
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithReportSuppressedDiagnostics($value) {}

    /**
     * Creates a new options instance with the concurrent build property set accordingly.
     * @param bool $concurrent
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithConcurrentBuild($concurrent) {}

    /**
     * Creates a new options instance with the deterministic property set accordingly.
     * @param bool $deterministic
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithDeterministic($deterministic) {}

    /**
     * Creates a new options instance with the specified output kind.
     * @param \Microsoft\CodeAnalysis\OutputKind $kind
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithOutputKind($kind) {}

    /**
     * Creates a new options instance with the specified platform.
     * @param \Microsoft\CodeAnalysis\Platform $platform
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithPlatform($platform) {}

    /**
     * Creates a new options instance with the specified public sign setting.
     * @param bool $publicSign
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithPublicSign($publicSign) {}

    /**
     * Creates a new options instance with optimizations enabled or disabled.
     * @param \Microsoft\CodeAnalysis\OptimizationLevel $value
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithOptimizationLevel($value) {}

    /**
     * @param \Microsoft\CodeAnalysis\XmlReferenceResolver $resolver
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithXmlReferenceResolver($resolver) {}

    /**
     * @param \Microsoft\CodeAnalysis\SourceReferenceResolver $resolver
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithSourceReferenceResolver($resolver) {}

    /**
     * @param \Microsoft\CodeAnalysis\MetadataReferenceResolver $resolver
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithMetadataReferenceResolver($resolver) {}

    /**
     * @param \Microsoft\CodeAnalysis\AssemblyIdentityComparer $comparer
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithAssemblyIdentityComparer($comparer) {}

    /**
     * @param \Microsoft\CodeAnalysis\StrongNameProvider $provider
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithStrongNameProvider($provider) {}

    /**
     * @param string $moduleName
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithModuleName($moduleName) {}

    /**
     * @param string $mainTypeName
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithMainTypeName($mainTypeName) {}

    /**
     * @param string $scriptClassName
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithScriptClassName($scriptClassName) {}

    /**
     * @param string $cryptoKeyContainer
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithCryptoKeyContainer($cryptoKeyContainer) {}

    /**
     * @param string $cryptoKeyFile
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithCryptoKeyFile($cryptoKeyFile) {}

    /**
     * @param bool $checkOverflow
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithOverflowChecks($checkOverflow) {}

    /**
     * @param \Microsoft\CodeAnalysis\MetadataImportOptions $value
     * @return \Microsoft\CodeAnalysis\CompilationOptions
     */
    public function WithMetadataImportOptions($value) {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
