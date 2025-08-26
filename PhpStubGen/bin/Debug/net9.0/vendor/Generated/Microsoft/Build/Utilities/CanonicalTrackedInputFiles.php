<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.CanonicalTrackedInputFiles
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class is the filetracking log interpreter for .read. tracking logs in canonical form or those that have been rooted (^) to make them canonical
 */
class CanonicalTrackedInputFiles
{
    /**
     * @method array ComputeSourcesNeedingCompilation(bool $searchForSubRootsInCompositeRootingMarkers)
     * @method void SaveTlog(\Microsoft\Build\Utilities\DependencyFilter $includeInTLog)
     * @method void RemoveEntriesForSource(array $source)
     * @method void RemoveDependencyFromEntry(\Microsoft\Build\Framework\ITaskItem $source, \Microsoft\Build\Framework\ITaskItem $dependencyToRemove)
     * @method void RemoveDependenciesFromEntryIfMissing(\Microsoft\Build\Framework\ITaskItem $source, \Microsoft\Build\Framework\ITaskItem $correspondingOutput)
     * @method void RemoveDependenciesFromEntryIfMissing(array $source)
     * @method void RemoveDependenciesFromEntryIfMissing(array $source, array $correspondingOutputs)
     */
    /**
     * This method computes the sources that need to be compiled based on the output files and the full dependency graph of inputs
     * @return array Array of files that need to be compiled
     */
    public function ComputeSourcesNeedingCompilation() {}

    /**
     * Test to see if the specified file is excluded from tracked dependency checking
     * @param string $fileName Full path of the file to test
     * @return bool
     */
    public function FileIsExcludedFromDependencyCheck($fileName) {}

    /**
     * This method will re-write the tlogs from the current output table new entries will be tracked.
     * @return void
     */
    public function SaveTlog() {}

    /**
     * Remove the output graph entries for the given sources and corresponding outputs
     * @param \Microsoft\Build\Framework\ITaskItem $source Source that should be removed from the graph
     * @return void
     */
    public function RemoveEntriesForSource($source) {}

    /**
     * Remove the entry in the input dependency graph corresponding to the rooting marker passed in.
     * @param string $rootingMarker The root to remove
     * @return void
     */
    public function RemoveEntryForSourceRoot($rootingMarker) {}

    /**
     * Remove the output graph entries for the given sources and corresponding outputs
     * @param array $sources Sources that should be removed from the graph
     * @param \Microsoft\Build\Framework\ITaskItem $dependencyToRemove A  to remove as a dependency.
     * @return void
     */
    public function RemoveDependencyFromEntry($sources, $dependencyToRemove) {}

    /**
     * Remove the output graph entries for the given sources and corresponding outputs
     * @param \Microsoft\Build\Framework\ITaskItem $source Source that should be removed from the graph
     * @return void
     */
    public function RemoveDependenciesFromEntryIfMissing($source) {}

}
