<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.CanonicalTrackedOutputFiles
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class is the filetracking log interpreter for .write. tracking logs in canonical form Canonical .write. logs need to be rooted, since the outputs need to be associated with an input.
 */
class CanonicalTrackedOutputFiles
{
    /**
     * @method array OutputsForSource(array $sources, bool $searchForSubRootsInCompositeRootingMarkers)
     * @method void AddComputedOutputsForSourceRoot(string $sourceKey, array $computedOutputs)
     * @method void SaveTlog(\Microsoft\Build\Utilities\DependencyFilter $includeInTLog)
     * @method void RemoveEntriesForSource(\Microsoft\Build\Framework\ITaskItem $source, \Microsoft\Build\Framework\ITaskItem $correspondingOutput)
     * @method void RemoveEntriesForSource(array $source)
     * @method void RemoveEntriesForSource(array $source, array $correspondingOutputs)
     * @method void RemoveDependencyFromEntry(\Microsoft\Build\Framework\ITaskItem $source, \Microsoft\Build\Framework\ITaskItem $dependencyToRemove)
     * @method void RemoveDependenciesFromEntryIfMissing(\Microsoft\Build\Framework\ITaskItem $source, \Microsoft\Build\Framework\ITaskItem $correspondingOutput)
     * @method void RemoveDependenciesFromEntryIfMissing(array $source)
     * @method void RemoveDependenciesFromEntryIfMissing(array $source, array $correspondingOutputs)
     */
    /**
     * Given a set of sources, removes from the dependency graph any roots that share the same outputs as the rooting marker constructed from the given set of sources.
     * @param array $sources The set of sources that form the rooting marker whose outputs should not be shared by any other rooting marker.
     * @return array An array of the rooting markers that were removed.
     */
    public function RemoveRootsWithSharedOutputs($sources) {}

    /**
     * Remove the specified ouput from the dependency graph for the given source file
     * @param string $sourceRoot The source file who's output is to be discarded
     * @param string $outputPathToRemove The output path to be removed
     * @return bool
     */
    public function RemoveOutputForSourceRoot($sourceRoot, $outputPathToRemove) {}

    /**
     * This method determines the outputs for a source root (as in the contents of a rooting marker)
     * @param array $sources The sources to find outputs for
     * @return array Array of outputs for the source
     */
    public function OutputsForNonCompositeSource($sources) {}

    /**
     * This method determines the outputs for a source root (as in the contents of a rooting marker)
     * @param array $sources The sources to find outputs for
     * @return array Array of outputs for the source
     */
    public function OutputsForSource($sources) {}

    /**
     * This method adds computed outputs for the given source key to the output graph
     * @param string $sourceKey The source to add outputs for
     * @param string $computedOutput The computed outputs for this source key
     * @return void
     */
    public function AddComputedOutputForSourceRoot($sourceKey, $computedOutput) {}

    /**
     * This method adds computed outputs for the given source key to the output graph
     * @param string $sourceKey The source to add outputs for
     * @param array $computedOutputs The computed outputs for this source key
     * @return void
     */
    public function AddComputedOutputsForSourceRoot($sourceKey, $computedOutputs) {}

    /**
     * This method will re-write the tlogs from the current output table new entries will be tracked.
     * @return void
     */
    public function SaveTlog() {}

    /**
     * Remove the output graph entries for the given sources and corresponding outputs
     * @param \Microsoft\Build\Framework\ITaskItem $source Sources that should be removed from the graph
     * @return void
     */
    public function RemoveEntriesForSource($source) {}

    /**
     * Remove the output graph entries for the given sources and corresponding outputs
     * @param array $sources Sources that should be removed from the graph
     * @param \Microsoft\Build\Framework\ITaskItem $dependencyToRemove The dependency to remove.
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
