<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Context
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Runtime context for a PHP application.
 */
class Context implements \Pchp\Core\IPhpAutoloadService, \System\IDisposable, \System\IServiceProvider, \Pchp\Core\IEncodingProvider
{
    /**
     * @var \Pchp\Core\IPhpAutoloadService
     * Gets instance of  to be used for resolving autoloads. Cannot get a null reference.
     */
    public $AutoloadService;

    /**
     * @var \Pchp\Core\IPhpConfigurationService
     * Gets a service providing access to current runtime configuration.
     */
    public $Configuration;

    /**
     * @var bool
     * Gets value indicating the context has been disposed.
     */
    public $IsDisposed;

    /**
     * @var bool
     * Gets whether error reporting is disabled or enabled.
     */
    public $ErrorReportingDisabled;

    /**
     * @var \Pchp\Core\BufferedOutput
     * Buffered output associated with the context.
     */
    public $BufferedOutput;

    /**
     * @var \System\IO\TextWriter
     * Stream where text output will be sent.
     */
    public $Output;

    /**
     * @var \System\IO\Stream
     * Stream where binary output will be sent.
     */
    public $OutputStream;

    /**
     * @var bool
     * Specifies whether script output is passed through .
     */
    public $IsOutputBuffered;

    /**
     * @var \System\Text\Encoding
     * Encoding used to convert between unicode strings and binary strings.
     */
    public $StringEncoding;

    /**
     * @var string
     * Gets name of the server API (aka PHP_SAPI PHP constant). Always a lowercase string. Cannot be null.
     */
    public $ServerApi;

    /**
     * @var \System\Globalization\NumberFormatInfo
     * Gets number format used for converting  to .
     */
    public $NumberFormat;

    /**
     * @var \System\Globalization\NumberFormatInfo
     * Gets invariant number format info for PHP semantic.
     */
    public static $InvariantNumberFormatInfo;

    /**
     * @var bool
     * Gets value indicating whether the application is a web application.
     */
    public $IsWebApplication;

    /**
     * @var \Pchp\Core\IHttpPhpContext
     * In case of a context providing web features, gets instance of  for HTTP request manipulation.  If it is a console context or a class library context, the property gets a null reference.
     */
    public $HttpPhpContext;

    /**
     * @var \Pchp\Core\Context\ScriptInfo
     * Gets or sets the initial script file.
     */
    public $MainScriptFile;

    /**
     * @var string
     * Root directory (web root or console app root) where loaded scripts are relative to. The root path does not end with directory separator.
     */
    public $RootPath;

    /**
     * @var string
     * Current working directory.
     */
    public $WorkingDirectory;

    /**
     * @var array
     * Set of include paths to be used to resolve full file path.
     */
    public $IncludePaths;

    /**
     * @var \Pchp\Core\TargetPhpLanguageAttribute
     * Gets target PHP language specification. By default, this is reflected from the compiled PHP script.
     */
    public $TargetPhpLanguage;

    /**
     * @var bool
     * Gets value indicating whether not defined classes should be automatically included when used for the first time. Does not apply when SPL autoloading gets enabled. This is intended for package distribution without the need of specifying autoload class map or a similar mechanism.
     */
    public $EnableImplicitAutoload;

    /**
     * @var \Pchp\Core\Context\IScriptingProvider
     * Gets dynamic scripting provider. Cannot be null.
     */
    public $ScriptingProvider;

    /**
     * @var \Pchp\Core\Context\IScriptingProvider
     * Gets dynamic scripting provider. Cannot be null.
     */
    public static $DefaultScriptingProvider;

    /**
     * @var \Pchp\Core\PhpArray
     * Array of global variables. Cannot be null.
     */
    public $Globals;

    /**
     * @var \Pchp\Core\PhpArray
     * Array of server and execution environment information. Cannot be null.
     */
    public $Server;

    /**
     * @var \Pchp\Core\PhpArray
     * An associative array of variables passed to the current script via the environment method. Cannot be null.
     */
    public $Env;

    /**
     * @var \Pchp\Core\PhpArray
     * An array that by default contains the contents of $_GET, $_POST and $_COOKIE. Cannot be null.
     */
    public $Request;

    /**
     * @var \Pchp\Core\PhpArray
     * An associative array of variables passed to the current script via the URL parameters. Cannot be null.
     */
    public $Get;

    /**
     * @var \Pchp\Core\PhpArray
     * An associative array of variables passed to the current script via the HTTP POST method. Cannot be null.
     */
    public $Post;

    /**
     * @var \Pchp\Core\PhpArray
     * An associative array of items uploaded to the current script via the HTTP POST method. Cannot be null.
     */
    public $Files;

    /**
     * @var \Pchp\Core\PhpArray
     * An associative array containing session variables available to the current script. Can be null.
     */
    public $Session;

    /**
     * @var \Pchp\Core\PhpArray
     * An associative array of variables passed to the current script via the HTTP POST method. Cannot be null.
     */
    public $Cookie;

    /**
     * @var string
     * Gets value of $HTTP_RAW_POST_DATA variable. Note this variable has been removed in PHP 7.0 and should not be used.
     */
    public $HttpRawPostData;

    /**
     * @method void DeclareFunction(string $name, \System\Delegate $delegate)
     * @method \Pchp\Core\PhpValue Call(string $function, array $arguments)
     * @method \System\Object Create(string $classname, array $arguments)
     * @method \System\Object Create(string $classname, array $arguments)
     * @method \System\Object Create(\System\RuntimeTypeHandle $caller, string $classname, array $arguments)
     * @method \System\Object Create(\System\RuntimeTypeHandle $caller, \Pchp\Core\Reflection\PhpTypeInfo $tinfo, array $arguments)
     * @method \Pchp\Core\Context CreateConsole(string $mainscript, array $args)
     * @method \Pchp\Core\Context CreateConsole(string $mainscript, string $rootPath, \System\IO\Stream $output, array $args)
     * @method \Pchp\Core\PhpValue Include(string $cd, string $path, \Pchp\Core\PhpArray $locals, \System\Object $this, \System\RuntimeTypeHandle $self, bool $once, bool $throwOnError)
     * @method void ApplyExecutionTimeout(int $seconds)
     * @method void Echo(string $value)
     * @method void Echo(\Pchp\Core\PhpString $value)
     * @method void Echo(array $value)
     * @method void Echo(\Pchp\Core\PhpValue $value)
     * @method void Echo(\Pchp\Core\PhpNumber $value)
     * @method void Echo(float $value)
     * @method void Echo(int $value)
     * @method void Echo(int $value)
     * @method void Echo(bool $value)
     */
    /**
     * Declare a runtime user function.
     * @param \Pchp\Core\Reflection\RoutineInfo $routine
     * @return void
     */
    public function DeclareFunction($routine) {}

    /**
     * Call a function by its name dynamically.
     * @param string $function Function name valid within current runtime context.
     * @return \Pchp\Core\PhpValue Returns value given from the function call.
     */
    public function Call($function) {}

    /**
     * Creates an instance of a type dynamically.
     * @param string $classname
     * @return \System\Object
     */
    public function Create($classname) {}

    /**
     * Gets value indicating that given extension was loaded.
     * @param string $extension
     * @return bool
     */
    public static function IsExtensionLoaded($extension) {}

    /**
     * Declares or redeclares script within runtime using delegate. The script will be available for inclusions.
     * @param string $relpath Relative path of the script without leading slash.
     * @param \Pchp\Core\Context\MainDelegate $main Script entry point.
     * @return void
     */
    public static function DeclareScript($relpath, $main) {}

    /**
     * Tries to resolve compiled script according to given path.
     * @param string $root
     * @param string $path
     * @return \Pchp\Core\Context\ScriptInfo
     */
    public static function TryResolveScript($root, $path) {}

    /**
     * Gets script according to its relative path as it was declared in .
     * @param string $relpath Relative script path.
     * @return \Pchp\Core\Context\ScriptInfo Script descriptor, can be invalid if script was not declared.
     */
    public static function TryGetDeclaredScript($relpath) {}

    /**
     * Defines a user constant.
     * @param string $name
     * @param \Pchp\Core\PhpValue $value
     * @param bool $ignorecase
     * @return bool
     */
    public function DefineConstant($name, $value, $ignorecase = null) {}

    /**
     * Determines whether a constant with given name is defined.
     * @param string $name
     * @return bool
     */
    public function IsConstantDefined($name) {}

    /**
     * Gets enumeration of all available constants and their values.
     * @param string $extension Optionally specify the extension name; only constants defined within this extension will be enumerated.
     * @return \Pchp\Core\Context\ConstsMap\Enumerator
     */
    public function GetConstants($extension = null) {}

    /**
     * Performs autoload from class map which is constructed in build time from specified class map and psr-4 schemas.
     * @param string $fullName
     * @param bool $onlyAllowed
     * @return \Pchp\Core\Reflection\PhpTypeInfo
     */
    public function AutoloadByTypeNameFromClassMap($fullName, $onlyAllowed) {}

    /**
     * Creates context to be used within a console application.
     * @param string $mainscript
     * @return \Pchp\Core\Context
     */
    public static function CreateConsole($mainscript) {}

    /**
     * Create default context with no output.
     * @param array $cmdargs Optional arguments to be passed to PHP $argv and $argc global variables. If the array is empty, variables are not created.
     * @return \Pchp\Core\Context
     */
    public static function CreateEmpty($cmdargs) {}

    /**
     * Load PHP scripts and referenced symbols from PHP assembly.
     * @param \System\Reflection\Assembly $assembly PHP assembly containing special  class.
     * @return void
     */
    public static function AddScriptReference($assembly) {}

    /**
     * @param \Pchp\Core\Reflection\RoutineInfo $routine
     * @return void
     */
    public function AssertFunctionDeclared($routine) {}

    /**
     * Gets declared function with given name. In case of more items they are considered as overloads.
     * @param string $name
     * @return \Pchp\Core\Reflection\RoutineInfo
     */
    public function GetDeclaredFunction($name) {}

    /**
     * Declare a runtime user type unser an aliased name.
     * @param \Pchp\Core\Reflection\PhpTypeInfo $tinfo Original type descriptor.
     * @param string $typename Type name alias, can differ from .
     * @return void
     */
    public function DeclareType($tinfo, $typename) {}

    /**
     * Called by runtime when it expects that given type is declared. If not, autoload is invoked and if the type mismatches or cannot be declared, an exception is thrown.
     * @param \Pchp\Core\Reflection\PhpTypeInfo $tinfo
     * @return void
     */
    public function ExpectTypeDeclared($tinfo) {}

    /**
     * Gets runtime type information, or null if type with given is name not declared.
     * @param string $name
     * @param bool $autoload
     * @return \Pchp\Core\Reflection\PhpTypeInfo
     */
    public function GetDeclaredType($name, $autoload = null) {}

    /**
     * Gets runtime type information, or throws if type with given name is not declared.
     * @param string $name
     * @param bool $autoload
     * @return \Pchp\Core\Reflection\PhpTypeInfo
     */
    public function GetDeclaredTypeOrThrow($name, $autoload = null) {}

    /**
     * Gets runtime type information of given type by its name. Resolves reserved type names according to current caller context. Returns null if type was not resolved.
     * @param string $name
     * @param \System\RuntimeTypeHandle $callerCtx
     * @param bool $autoload
     * @return \Pchp\Core\Reflection\PhpTypeInfo
     */
    public function ResolveType($name, $callerCtx, $autoload = null) {}

    /**
     * Resolves path according to PHP semantics, lookups the file in runtime tables and calls its Main method within the global scope.
     * @param string $dir Current script directory. Used for relative path resolution. Can be null to not resolve against current directory.
     * @param string $path The relative or absolute path to resolve and include.
     * @param bool $once Whether to include according to include once semantics.
     * @param bool $throwOnError Whether to include according to require semantics.
     * @return \Pchp\Core\PhpValue Inclusion result value.
     */
    public function Include($dir, $path, $once = null, $throwOnError = null) {}

    /**
     * Handles program unhandled exception according to PHP's semantic. If no user exception handler is defined, the function returns false.
     * @param \System\Exception $exception Unhandled exception. Cannot be null.
     * @return bool Value indicating the exception was handled.
     */
    public function OnUnhandledException($exception) {}

    /**
     * Sets the request time limit, from now. Infinite span causes the pending time limit to be canceled.
     * @param \System\TimeSpan $span
     * @return void
     */
    public function ApplyExecutionTimeout($span) {}

    /**
     * @param \System\IDisposable $obj
     * @return void
     */
    public function RegisterDisposable($obj) {}

    /**
     * @param \System\IDisposable $obj
     * @return void
     */
    public function UnregisterDisposable($obj) {}

    /**
     * Checks whether the given filename is a path to a temporary file (for example created using the filet upload mechanism).
     * @param string $path
     * @return bool
     */
    public function IsTemporaryFile($path) {}

    /**
     * Removes a file from a list of temporary files.
     * @param string $path A full path to the file.
     * @return bool
     */
    public function RemoveTemporaryFile($path) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * Disables error reporting. Can be called for multiple times. To enable reporting again should be called as many times as  was.
     * @return void
     */
    public function DisableErrorReporting() {}

    /**
     * Enables error reporting disabled by a single call to .
     * @return void
     */
    public function EnableErrorReporting() {}

    /**
     * Performs debug assertion.
     * @param bool $condition Condition to be checked.
     * @param \Pchp\Core\PhpValue $action Either nothing, a message or a Throwable(implementing ).
     * @return bool
     */
    public function Assert($condition, $action = null) {}

    /**
     * @param \System\Object $value
     * @return void
     */
    public function Echo($value) {}

    /**
     * Gets registered stream wrapper for given scheme.
     * @param string $scheme
     * @return \Pchp\Core\Context\IStreamWrapper Stream wrapper instance or null if there is no wrapper registered for the given scheme or the wrapper factory method returned null.
     */
    public static function GetGlobalStreamWrapper($scheme) {}

    /**
     * Performs autoload of given type name and gets its  (type descriptor).
     * @param string $fullName Full class, interface or trait name.
     * @return \Pchp\Core\Reflection\PhpTypeInfo Type descriptor or a null reference if the process couldn't resolve the type.
     */
    public function AutoloadTypeByName($fullName) {}

    /**
     * @param \System\Type $serviceType
     * @return \System\Object
     */
    public function GetService($serviceType) {}

    /**
     * @return \System\Text\Encoding
     */
    public function get_StringEncoding() {}

}
