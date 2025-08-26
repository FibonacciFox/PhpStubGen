<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\Profiler;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.Profiler.EvaluationLocation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a location for different evaluation elements tracked by the EvaluationProfiler.
 */
class EvaluationLocation extends \System\ValueType
{
    /**
     * @var int
     */
    public $Id;

    /**
     * @var \Microsoft\Build\Framework\Profiler\EvaluationPass
     */
    public $EvaluationPass;

    /**
     * @var string
     */
    public $EvaluationPassDescription;

    /**
     * @var string
     */
    public $File;

    /**
     * @var string
     */
    public $ElementName;

    /**
     * @var string
     */
    public $ElementDescription;

    /**
     * @var \Microsoft\Build\Framework\Profiler\EvaluationLocationKind
     */
    public $Kind;

    /**
     * @var bool
     */
    public $IsEvaluationPass;

    /**
     * @var \Microsoft\Build\Framework\Profiler\EvaluationLocation
     * An empty location, used as the starting instance.
     */
    public static $EmptyLocation;

    /**
     * @return \Microsoft\Build\Framework\Profiler\EvaluationLocation
     */
    public static function CreateLocationForAggregatedGlob() {}

    /**
     * @param \Microsoft\Build\Framework\Profiler\EvaluationPass $evaluationPass
     * @param string $passDescription
     * @return \Microsoft\Build\Framework\Profiler\EvaluationLocation
     */
    public function WithEvaluationPass($evaluationPass, $passDescription = null) {}

    /**
     * @param string $file
     * @return \Microsoft\Build\Framework\Profiler\EvaluationLocation
     */
    public function WithFile($file) {}

    /**
     * @param string $globDescription
     * @return \Microsoft\Build\Framework\Profiler\EvaluationLocation
     */
    public function WithGlob($globDescription) {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
