<?php
declare(strict_types=1);

namespace Peachpie\Library\Network;

/**
 * Stub generated from .NET type Peachpie.Library.Network.CURLResource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * CURL resource.
 */
class CURLResource extends \Pchp\Core\PhpResource
{
    /**
     * @var bool
     * CURLINFO_HEADER_OUT option.
     */
    public $StoreRequestHeaders;

    /**
     * @var bool
     * Whether to enable verbose output to STDERR (or ).
     */
    public $Verbose;

    /**
     * @var string
     */
    public $Url;

    /**
     * @var string
     */
    public $DefaultSheme;

    /**
     * @var bool
     */
    public $FollowLocation;

    /**
     * @var int
     * default is -1 for an infinite number of redirects in curl
     */
    public $MaxRedirects;

    /**
     * @var int
     * The maximum number of milliseconds to allow cURL functions to execute.
     */
    public $Timeout;

    /**
     * @var int
     * Gets or sets a timeout, in milliseconds, to wait until the 100-Continue is received from the server.
     */
    public $ContinueTimeout;

    /**
     * @var int
     * If set, specifies the size of internal buffer used for read when passing response content to user's function.
     */
    public $BufferSize;

    /**
     * @var \Pchp\Library\Streams\PhpStream
     * Alternative output for .
     */
    public $VerboseOutput;

    /**
     * @var bool
     * TRUE to fail verbosely if the HTTP code returned is greater than or equal to 400. The default behavior is to return the page normally, ignoring the code. flag.
     */
    public $FailOnError;

    /**
     * @var bool
     * option.
     */
    public $SafeUpload;

    /**
     * @var bool
     * Gets value indicating whether to notifi download/upload progress via  callback. Ref  option. Default is false.
     */
    public $Progress;

    /**
     * @var string
     */
    public $Method;

    /**
     * @var \Pchp\Core\PhpValue
     * The full data to post in a HTTP "POST" operation. This parameter can either be passed as a urlencoded string like 'para1=val1&para2=val2&...' or as an array with the field name as key and field data as value. If value is an array, the Content-Type header will be set to multipart/form-data.
     */
    public $PostFields;

    /**
     * @var string
     * The value of the Cookie header. Ignored if already present in .
     */
    public $CookieHeader;

    /**
     * @var \System\Net\CookieCollection
     * As long as  is set (regardless of the value, even null suffices), the cookies retrieved from the server are recorded. Otherwise this reference is null.
     */
    public $Cookies;

    /**
     * @var string
     */
    public $Username;

    /**
     * @var string
     */
    public $Password;

    /**
     * @var string
     */
    public $ProxyType;

    /**
     * @var string
     */
    public $ProxyHost;

    /**
     * @var int
     */
    public $ProxyPort;

    /**
     * @var string
     */
    public $ProxyUsername;

    /**
     * @var string
     */
    public $ProxyPassword;

    /**
     * Resets the options to default values.
     * @return void
     */
    public function ResetOptions() {}

}
