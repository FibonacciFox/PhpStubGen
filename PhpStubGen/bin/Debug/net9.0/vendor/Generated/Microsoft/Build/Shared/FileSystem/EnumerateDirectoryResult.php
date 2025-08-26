<?php
declare(strict_types=1);

namespace Microsoft\Build\Shared\FileSystem;

/**
 * Stub generated from .NET type Microsoft.Build.Shared.FileSystem.WindowsNative.EnumerateDirectoryResult
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the result of attempting to enumerate a directory.
 */
class EnumerateDirectoryResult extends \System\ValueType
{
    /**
     * @var bool
     * Indicates if enumeration succeeded.
     */
    public $Succeeded;

    /**
     * Throws an exception if the native error code could not be canonicalized (a fairly exceptional circumstance). This is allowed when  is .
     * @return \Microsoft\Build\Shared\FileSystem\NativeWin32Exception
     */
    public function ThrowForUnknownError() {}

    /**
     * Throws an exception if the native error code was corresponds to a known (and enumeration was not successful).
     * @return \Microsoft\Build\Shared\FileSystem\NativeWin32Exception
     */
    public function ThrowForKnownError() {}

    /**
     * Creates (but does not throw) an exception for this result. The result must not be successful.
     * @return \Microsoft\Build\Shared\FileSystem\NativeWin32Exception
     */
    public function CreateExceptionForError() {}

}
