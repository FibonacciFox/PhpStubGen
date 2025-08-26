<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.ToolLocationHelper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * ToolLocationHelper provides utility methods for locating .NET Framework and .NET Framework SDK directories and files. NOTE: All public methods of this class are available to MSBuild projects for use in functions - they must be safe for use during project evaluation.
 */
abstract class ToolLocationHelper
{
    /**
     * @var string
     * The current ToolsVersion.
     */
    public static $CurrentToolsVersion;

    /**
     * @var string
     * Gets the fully qualified path to the system directory i.e. %SystemRoot%\System32
     */
    public static $PathToSystem;

    /**
     * @method string GetPlatformExtensionSDKLocation(string $sdkMoniker, string $targetPlatformIdentifier, \System\Version $targetPlatformVersion, array $diskRoots, string $registryRoot)
     * @method string GetPlatformExtensionSDKLocation(string $sdkMoniker, string $targetPlatformIdentifier, \System\Version $targetPlatformVersion, array $diskRoots, array $extensionDiskRoots, string $registryRoot)
     * @method string GetPlatformExtensionSDKLocation(string $sdkMoniker, string $targetPlatformIdentifier, string $targetPlatformVersion)
     * @method string GetPlatformExtensionSDKLocation(string $sdkMoniker, string $targetPlatformIdentifier, string $targetPlatformVersion, string $diskRoots, string $registryRoot)
     * @method string GetPlatformExtensionSDKLocation(string $sdkMoniker, string $targetPlatformIdentifier, string $targetPlatformVersion, string $diskRoots, string $extensionDiskRoots, string $registryRoot)
     * @method string GetPlatformSDKPropsFileLocation(string $sdkIdentifier, string $sdkVersion, string $targetPlatformIdentifier, string $targetPlatformMinVersion, string $targetPlatformVersion, string $diskRoots, string $registryRoot)
     * @method array GetTargetPlatformReferences(string $sdkIdentifier, string $sdkVersion, string $targetPlatformIdentifier, string $targetPlatformMinVersion, string $targetPlatformVersion, string $diskRoots, string $registryRoot)
     * @method array GetPlatformOrFrameworkExtensionSdkReferences(string $extensionSdkMoniker, string $targetSdkIdentifier, string $targetSdkVersion, string $diskRoots, string $extensionDiskRoots, string $registryRoot, string $targetPlatformIdentifier, string $targetPlatformVersion)
     * @method string GetPlatformSDKLocation(string $targetPlatformIdentifier, \System\Version $targetPlatformVersion, array $diskRoots, string $registryRoot)
     * @method string GetPlatformSDKLocation(string $targetPlatformIdentifier, string $targetPlatformVersion)
     * @method string GetPlatformSDKLocation(string $targetPlatformIdentifier, string $targetPlatformVersion, string $diskRoots, string $registryRoot)
     * @method string GetPlatformSDKDisplayName(string $targetPlatformIdentifier, string $targetPlatformVersion, string $diskRoots, string $registryRoot)
     * @method string GetLatestSDKTargetPlatformVersion(string $sdkIdentifier, string $sdkVersion, array $sdkRoots)
     * @method string GetDotNetFrameworkSdkRootRegistryKey(\Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version, \Microsoft\Build\Utilities\VisualStudioVersion $visualStudioVersion)
     * @method string GetDotNetFrameworkSdkInstallKeyValue(\Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version, \Microsoft\Build\Utilities\VisualStudioVersion $visualStudioVersion)
     * @method string GetPathToDotNetFramework(\Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version, \Microsoft\Build\Utilities\DotNetFrameworkArchitecture $architecture)
     * @method string GetPathToDotNetFrameworkSdk(\Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version)
     * @method string GetPathToDotNetFrameworkSdk(\Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version, \Microsoft\Build\Utilities\VisualStudioVersion $visualStudioVersion)
     * @method string GetPathToStandardLibraries(string $targetFrameworkIdentifier, string $targetFrameworkVersion, string $targetFrameworkProfile, string $platformTarget)
     * @method string GetPathToStandardLibraries(string $targetFrameworkIdentifier, string $targetFrameworkVersion, string $targetFrameworkProfile, string $platformTarget, string $targetFrameworkRootPath)
     * @method string GetPathToStandardLibraries(string $targetFrameworkIdentifier, string $targetFrameworkVersion, string $targetFrameworkProfile, string $platformTarget, string $targetFrameworkRootPath, string $targetFrameworkFallbackSearchPaths)
     * @method string GetPathToDotNetFrameworkSdkFile(string $fileName, \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version)
     * @method string GetPathToDotNetFrameworkSdkFile(string $fileName, \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version, \Microsoft\Build\Utilities\VisualStudioVersion $visualStudioVersion)
     * @method string GetPathToDotNetFrameworkSdkFile(string $fileName, \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version, \Microsoft\Build\Utilities\DotNetFrameworkArchitecture $architecture)
     * @method string GetPathToDotNetFrameworkSdkFile(string $fileName, \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version, \Microsoft\Build\Utilities\VisualStudioVersion $visualStudioVersion, \Microsoft\Build\Utilities\DotNetFrameworkArchitecture $architecture)
     * @method string GetPathToWindowsSdkFile(string $fileName, \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version, \Microsoft\Build\Utilities\VisualStudioVersion $visualStudioVersion, \Microsoft\Build\Utilities\DotNetFrameworkArchitecture $architecture)
     * @method string GetPathToBuildTools(string $toolsVersion, \Microsoft\Build\Utilities\DotNetFrameworkArchitecture $architecture)
     * @method string GetPathToBuildToolsFile(string $fileName, string $toolsVersion, \Microsoft\Build\Utilities\DotNetFrameworkArchitecture $architecture)
     * @method string GetPathToDotNetFrameworkFile(string $fileName, \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version, \Microsoft\Build\Utilities\DotNetFrameworkArchitecture $architecture)
     */
    /**
     * Given an SDKName, targetPlatformIdentifier and TargetPlatformVersion search the default sdk locations for the passed in sdk name. The format of the sdk moniker is  SDKName, Version=X.X
     * @param string $sdkMoniker Name of the SDK to determine the installation location for.
     * @param string $targetPlatformIdentifier Targeted platform to find SDKs for
     * @param \System\Version $targetPlatformVersion Targeted platform version to find SDKs for
     * @return string Location of the SDK if it is found, empty string if it could not be found
     */
    public static function GetPlatformExtensionSDKLocation($sdkMoniker, $targetPlatformIdentifier, $targetPlatformVersion) {}

    /**
     * Get the location of the target platform SDK props file for a given {SDKI, SDKV, TPI, TPMinV, TPV} combination.
     * @param string $sdkIdentifier The OneCore SDK identifier that defines OnceCore SDK root
     * @param string $sdkVersion The verision of the OneCore SDK
     * @param string $targetPlatformIdentifier Identifier for the targeted platform
     * @param string $targetPlatformMinVersion The min version of the targeted platform
     * @param string $targetPlatformVersion The version of the targeted platform
     * @return string Location of the target platform SDK props file without .props filename
     */
    public static function GetPlatformSDKPropsFileLocation($sdkIdentifier, $sdkVersion, $targetPlatformIdentifier, $targetPlatformMinVersion, $targetPlatformVersion) {}

    /**
     * Gathers the set of platform winmds for a particular {SDKI, SDKV, TPI, TPMinV, TPV} combination
     * @param string $sdkIdentifier
     * @param string $sdkVersion
     * @param string $targetPlatformIdentifier
     * @param string $targetPlatformMinVersion
     * @param string $targetPlatformVersion
     * @return array
     */
    public static function GetTargetPlatformReferences($sdkIdentifier, $sdkVersion, $targetPlatformIdentifier, $targetPlatformMinVersion, $targetPlatformVersion) {}

    /**
     * Gathers the specified extension SDK references for the given target SDK
     * @param string $extensionSdkMoniker The moniker is the Name/Version string. Example: "Windows Desktop, Version=10.0.0.1"
     * @param string $targetSdkIdentifier The target SDK name.
     * @param string $targetSdkVersion The target SDK version.
     * @param string $diskRoots The disk roots used to gather installed SDKs.
     * @param string $extensionDiskRoots The disk roots used to gather installed extension SDKs.
     * @param string $registryRoot The registry root used to gather installed extension SDKs.
     * @return array
     */
    public static function GetPlatformOrFrameworkExtensionSdkReferences($extensionSdkMoniker, $targetSdkIdentifier, $targetSdkVersion, $diskRoots, $extensionDiskRoots, $registryRoot) {}

    /**
     * Return the versioned/unversioned SDK content folder path
     * @param string $sdkIdentifier The identifier of the SDK
     * @param string $sdkVersion The verision of the SDK
     * @param string $targetPlatformIdentifier The identifier of the targeted platform
     * @param string $targetPlatformMinVersion The min version of the targeted platform
     * @param string $targetPlatformVersion The version of the targeted platform
     * @param string $folderName The content folder name under SDK path
     * @param string $diskRoot An optional disk root to search.  A value should only be passed from a unit test.
     * @return string The SDK content folder path
     */
    public static function GetSDKContentFolderPath($sdkIdentifier, $sdkVersion, $targetPlatformIdentifier, $targetPlatformMinVersion, $targetPlatformVersion, $folderName, $diskRoot = null) {}

    /**
     * Given a target platform identifier and a target platform version search the default sdk locations for the platform sdk for the target platform.
     * @param string $targetPlatformIdentifier Targeted platform to find SDKs for
     * @param \System\Version $targetPlatformVersion Targeted platform version to find SDKs for
     * @return string Location of the SDK if it is found, empty string if it could not be found
     */
    public static function GetPlatformSDKLocation($targetPlatformIdentifier, $targetPlatformVersion) {}

    /**
     * Given a target platform identifier and version, get the display name for that platform SDK.
     * @param string $targetPlatformIdentifier
     * @param string $targetPlatformVersion
     * @return string
     */
    public static function GetPlatformSDKDisplayName($targetPlatformIdentifier, $targetPlatformVersion) {}

    /**
     * Given an SDK Identifier and SDK version, return the latest installed platform.
     * @param string $sdkIdentifier SDK for which to find the latest installed platform
     * @param string $sdkVersion SDK version for which to find the latest installed platform
     * @return string The latest installed version for the given SDK
     */
    public static function GetLatestSDKTargetPlatformVersion($sdkIdentifier, $sdkVersion) {}

    /**
     * Returns folders in VS installs of specified range of versions (starting with 15.0) separated by ';'.
     * @param string $minVersionString Optional. If specified, only VS instances with this or bigger version will be included.
     * @param string $maxVersionString Optional. If specified, only VS instances with smaller versions will be included. For instance, 16.0 means that only 15.* versions will be included.
     * @param string $subFolder Optional. If specified, the returned list will contain [VSInstallDir][subFolder] paths
     * @return string Returns folders in VS installs in VS version descending order separated by ';'
     */
    public static function GetFoldersInVSInstallsAsString($minVersionString = null, $maxVersionString = null, $subFolder = null) {}

    /**
     * Finds first folder in the list which contains all given files. Returns an empty string if not found.
     * @param string $possibleRoots Root folders separated by ';'
     * @param string $relativeFilePaths Relative file paths to find under root folders, separated by ';'.
     * @return string The first root folder in the given list, which contains all files. Empty string if not found.
     */
    public static function FindRootFolderWhereAllFilesExist($possibleRoots, $relativeFilePaths) {}

    /**
     * Returns the prefix of the .NET Framework version folder (e.g. "v2.0")
     * @param \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version Version of the targeted .NET Framework
     * @return string
     */
    public static function GetDotNetFrameworkVersionFolderPrefix($version) {}

    /**
     * Returns the full name of the .NET Framework root registry key
     * @param \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version Version of the targeted .NET Framework
     * @return string
     */
    public static function GetDotNetFrameworkRootRegistryKey($version) {}

    /**
     * Returns the full name of the .NET Framework SDK root registry key.  When targeting .NET 3.5 or above, looks in the locations associated with Visual Studio 2010.  If you wish to target the .NET Framework SDK that ships with Visual Studio Dev11 or later, please use the override that specifies a VisualStudioVersion.
     * @param \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version Version of the targeted .NET Framework
     * @return string
     */
    public static function GetDotNetFrameworkSdkRootRegistryKey($version) {}

    /**
     * Name of the value of GetDotNetFrameworkRootRegistryKey that contains the SDK install root path. When targeting .NET 3.5 or above, looks in the locations associated with Visual Studio 2010.  If you wish to target the .NET Framework SDK that ships with Visual Studio Dev11 or later, please use the override that specifies a VisualStudioVersion.
     * @param \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version Version of the targeted .NET Framework
     * @return string
     */
    public static function GetDotNetFrameworkSdkInstallKeyValue($version) {}

    /**
     * Get a fully qualified path to the frameworks root directory.
     * @param \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version Version of the targeted .NET Framework
     * @return string Will return 'null' if there is no target frameworks on this machine.
     */
    public static function GetPathToDotNetFramework($version) {}

    /**
     * Returns the path to the "bin" directory of the latest .NET Framework SDK. When targeting .NET 3.5 or above, looks in the locations associated with Visual Studio 2010.  If you wish to target the .NET Framework SDK that ships with Visual Studio Dev11 or later, please use the override that specifies a VisualStudioVersion.
     * @return string Path string.
     */
    public static function GetPathToDotNetFrameworkSdk() {}

    /**
     * Returns the path to the reference assemblies location for the given framework version.
     * @param \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version Version of the targeted .NET Framework
     * @return string Path string.
     */
    public static function GetPathToDotNetFrameworkReferenceAssemblies($version) {}

    /**
     * Returns the path to the reference assemblies location for the given target framework's standard libraries (i.e. mscorlib). This method will assume the requested ReferenceAssemblyRoot path will be the ProgramFiles directory specified by Environment.SpecialFolder.ProgramFiles In additon when the .NETFramework or .NET Framework targetFrameworkIdentifiers are seen and targetFrameworkVersion is 2.0, 3.0, 3.5 or 4.0 we will return the correctly chained reference assembly paths for the legacy .net frameworks. This chaining will use the existing GetPathToDotNetFrameworkReferenceAssemblies to build up the list of reference assembly paths.
     * @param string $targetFrameworkIdentifier Identifier being targeted
     * @param string $targetFrameworkVersion Version being targeted
     * @param string $targetFrameworkProfile Profile being targeted
     * @return string Collection of reference assembly locations.
     */
    public static function GetPathToStandardLibraries($targetFrameworkIdentifier, $targetFrameworkVersion, $targetFrameworkProfile) {}

    /**
     * Figures out a display name given the target framework details. This is the equivalent of the target framework moniker, but for display. If one cannot be found from the redist list file, a synthesized one is returned, so there is always a display name.
     * @param string $targetFrameworkDirectory
     * @param \System\Runtime\Versioning\FrameworkName $frameworkName
     * @return string
     */
    public static function GetDisplayNameForTargetFrameworkDirectory($targetFrameworkDirectory, $frameworkName) {}

    /**
     * Clear out the appdomain wide cache of Platform and Extension SDKs.
     * @return void
     */
    public static function ClearSDKStaticCache() {}

    /**
     * Get a fully qualified path to a file in the latest .NET Framework SDK. Error if the .NET Framework SDK can't be found. When targeting .NET 3.5 or above, looks in the locations associated with Visual Studio 2010.  If you wish to target the .NET Framework SDK that ships with Visual Studio Dev11 or later, please use the override that specifies a VisualStudioVersion.
     * @param string $fileName File name to locate in the .NET Framework SDK directory
     * @return string Path string.
     */
    public static function GetPathToDotNetFrameworkSdkFile($fileName) {}

    /**
     * Returns the path to the Windows SDK for the desired .NET Framework and Visual Studio version.  Note that this is only supported for a targeted .NET Framework version of 4.5 and above.
     * @param \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version Target .NET Framework version
     * @param \Microsoft\Build\Utilities\VisualStudioVersion $visualStudioVersion Version of Visual Studio associated with the SDK.
     * @return string Path to the appropriate Windows SDK location
     */
    public static function GetPathToWindowsSdk($version, $visualStudioVersion) {}

    /**
     * Returns the path to a file in the Windows SDK for the desired .NET Framework and Visual Studio version.  Note that this is only supported for a targeted .NET Framework version of 4.5 and above.
     * @param string $fileName The name of the file being requested.
     * @param \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version Target .NET Framework version.
     * @param \Microsoft\Build\Utilities\VisualStudioVersion $visualStudioVersion Version of Visual Studio associated with the SDK.
     * @return string Path to the appropriate Windows SDK file
     */
    public static function GetPathToWindowsSdkFile($fileName, $version, $visualStudioVersion) {}

    /**
     * Given a ToolsVersion, return the path to the MSBuild tools for that ToolsVersion
     * @param string $toolsVersion The ToolsVersion for which to get the tools path
     * @return string The tools path folder of the appropriate ToolsVersion if it exists, otherwise null.
     */
    public static function GetPathToBuildTools($toolsVersion) {}

    /**
     * Given the name of a file and a ToolsVersion, return the path to that file in the MSBuild tools path for that ToolsVersion
     * @param string $fileName The file to find the path to
     * @param string $toolsVersion The ToolsVersion in which to find the file
     * @return string The path to the file in the tools path folder of the appropriate ToolsVersion if it exists, otherwise null.
     */
    public static function GetPathToBuildToolsFile($fileName, $toolsVersion) {}

    /**
     * Get a fully qualified path to a file in the frameworks root directory.
     * @param string $fileName File name to locate in the .NET Framework directory
     * @param \Microsoft\Build\Utilities\TargetDotNetFrameworkVersion $version Version of the targeted .NET Framework
     * @return string Will return 'null' if there is no target frameworks on this machine.
     */
    public static function GetPathToDotNetFrameworkFile($fileName, $version) {}

    /**
     * Get a fully qualified path to a file in the system directory (i.e. %SystemRoot%\System32)
     * @param string $fileName File name to locate in the system directory
     * @return string Path string.
     */
    public static function GetPathToSystemFile($fileName) {}

    /**
     * This method will return the highest version of a target framework moniker based on the identifier. This method will only find full frameworks, this means no profiles will be returned.
     * @param string $targetFrameworkRootDirectory
     * @param string $frameworkIdentifier
     * @return \System\Runtime\Versioning\FrameworkName
     */
    public static function HighestVersionOfTargetFrameworkIdentifier($targetFrameworkRootDirectory, $frameworkIdentifier) {}

    /**
     * Will return the root location for the reference assembly directory under the program files directory.
     * @return string
     */
    public static function GetProgramFilesReferenceAssemblyRoot() {}

}
