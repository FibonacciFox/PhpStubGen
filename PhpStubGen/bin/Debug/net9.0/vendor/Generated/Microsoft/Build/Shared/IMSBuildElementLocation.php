<?php
declare(strict_types=1);

namespace Microsoft\Build\Shared;

/**
 * Stub generated from .NET type Microsoft.Build.Shared.IMSBuildElementLocation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the location information for error reporting purposes.  This is normally used to associate a run-time error with the original XML. This is not used for arbitrary errors from tasks, which store location in a BuildXXXXEventArgs. All implementations should be IMMUTABLE. Any editing of the project XML through the MSBuild API's will invalidate locations in that XML until the XML is reloaded.
 */
interface IMSBuildElementLocation
{
    /**
     * @property string $File The file from which this particular element originated.  It may differ from the ProjectFile if, for instance, it was part of an import or originated in a targets file. Should always have a value. If not known, returns empty string.
     * @property int $Line The line number where this element exists in its file. The first line is numbered 1. Zero indicates "unknown location".
     * @property int $Column The column number where this element exists in its file. The first column is numbered 1. Zero indicates "unknown location".
     * @property string $LocationString The location in a form suitable for replacement into a message.
     */
}
