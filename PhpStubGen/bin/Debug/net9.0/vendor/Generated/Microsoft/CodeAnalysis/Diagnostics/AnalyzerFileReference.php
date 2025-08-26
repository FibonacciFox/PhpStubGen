<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.AnalyzerFileReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents analyzers stored in an analyzer assembly file.
 */
class AnalyzerFileReference extends \Microsoft\CodeAnalysis\Diagnostics\AnalyzerReference
{
    /**
     * @var string
     */
    public $FullPath;

    /**
     * @var \Microsoft\CodeAnalysis\IAnalyzerAssemblyLoader
     */
    public $AssemblyLoader;

    /**
     * @var string
     */
    public $Display;

    /**
     * @var \System\Object
     */
    public $Id;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->AnalyzerLoadFailed->add(callable $callback);
     */
    public $AnalyzerLoadFailed;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\Diagnostics\AnalyzerFileReference $other)
     * @method bool Equals(\Microsoft\CodeAnalysis\Diagnostics\AnalyzerReference $other)
     */
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return \System\Reflection\Assembly
     */
    public function GetAssembly() {}

}
