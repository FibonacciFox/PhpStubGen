<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.FlatTrackingData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Class used to store and interrogate inputs and outputs recorded by tracking operations.
 */
class FlatTrackingData
{
    /**
     * @var string
     * The path for the oldest file we have seen
     */
    public $OldestFileName;

    /**
     * @var \System\DateTime
     * The time for the oldest file we have seen
     */
    public $OldestFileTime;

    /**
     * @var \System\DateTime
     * The time for the oldest file we have seen
     */
    public $OldestFileTimeUtc;

    /**
     * @var string
     * The path for the newest file we have seen
     */
    public $NewestFileName;

    /**
     * @var \System\DateTime
     * The time for the newest file we have seen
     */
    public $NewestFileTime;

    /**
     * @var \System\DateTime
     * The time for the newest file we have seen
     */
    public $NewestFileTimeUtc;

    /**
     * @var bool
     * Should root markers in the TLog be treated as file accesses, or only as markers?
     */
    public $TreatRootMarkersAsEntries;

    /**
     * @var bool
     * Should files in the TLog but no longer exist be skipped or recorded?
     */
    public $SkipMissingFiles;

    /**
     * @var array
     * The TLog files that back this structure
     */
    public $TlogFiles;

    /**
     * @var \System\DateTime
     * The time of the newest Tlog
     */
    public $NewestTLogTime;

    /**
     * @var \System\DateTime
     * The time of the newest Tlog
     */
    public $NewestTLogTimeUtc;

    /**
     * @var string
     * The path of the newest TLog file
     */
    public $NewestTLogFileName;

    /**
     * @var bool
     * Are all the TLogs that were passed to us actually available on disk?
     */
    public $TlogsAvailable;

    /**
     * @method void SaveTlog(\Microsoft\Build\Utilities\DependencyFilter $includeInTLog)
     * @method bool IsUpToDate(\Microsoft\Build\Utilities\TaskLoggingHelper $Log, \Microsoft\Build\Utilities\UpToDateCheckType $upToDateCheckType, \Microsoft\Build\Utilities\FlatTrackingData $inputs, \Microsoft\Build\Utilities\FlatTrackingData $outputs)
     */
    /**
     * Update the current state of entry details for the dependency table
     * @return void
     */
    public function UpdateFileEntryDetails() {}

    /**
     * Test to see if the specified file is excluded from tracked dependency checking
     * @param string $fileName Full path of the file to test
     * @return bool
     */
    public function FileIsExcludedFromDependencyCheck($fileName) {}

    /**
     * This method will re-write the tlogs from the output table
     * @return void
     */
    public function SaveTlog() {}

    /**
     * Returns cached value for last write time of file. Update the cache if it is the first time someone asking for that file
     * @param string $file
     * @return \System\DateTime
     */
    public function GetLastWriteTimeUtc($file) {}

    /**
     * Checks to see if the tracking data indicates that everything is up to date according to UpToDateCheckType. Note: If things are not up to date, then the TLogs are compacted to remove all entries in preparation to re-track execution of work.
     * @param \Microsoft\Build\Utilities\Task $hostTask The  host
     * @param \Microsoft\Build\Utilities\UpToDateCheckType $upToDateCheckType UpToDateCheckType
     * @param array $readTLogNames The array of read tlogs
     * @param array $writeTLogNames The array of write tlogs
     * @return bool
     */
    public static function IsUpToDate($hostTask, $upToDateCheckType, $readTLogNames, $writeTLogNames) {}

    /**
     * Once tracked operations have been completed then we need to compact / finalize the Tlogs based on the success of the tracked execution. If it fails, then we clean out the TLogs. If it succeeds then we clean temporary files from the TLogs and re-write them.
     * @param bool $trackedOperationsSucceeded
     * @param array $readTLogNames
     * @param array $writeTLogNames
     * @param array $trackedFilesToRemoveFromTLogs
     * @return void
     */
    public static function FinalizeTLogs($trackedOperationsSucceeded, $readTLogNames, $writeTLogNames, $trackedFilesToRemoveFromTLogs) {}

}
