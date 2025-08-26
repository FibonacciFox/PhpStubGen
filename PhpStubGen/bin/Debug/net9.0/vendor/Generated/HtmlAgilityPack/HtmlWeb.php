<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlWeb
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A utility class to get HTML document from HTTP.
 */
class HtmlWeb
{
    /**
     * @var \System\Net\DecompressionMethods
     * Gets or sets the automatic decompression.
     */
    public $AutomaticDecompression;

    /**
     * @var int
     * Gets or sets the timeout value in milliseconds. Must be greater than zero. A value of -1 sets the timeout to be infinite.
     */
    public $Timeout;

    /**
     * @var bool
     * Gets or Sets a value indicating if document encoding must be automatically detected.
     */
    public $AutoDetectEncoding;

    /**
     * @var \System\Text\Encoding
     * Gets or sets the Encoding used to override the response stream from any web request
     */
    public $OverrideEncoding;

    /**
     * @var bool
     * Gets or Sets a value indicating whether to get document only from the cache. If this is set to true and document is not found in the cache, nothing will be loaded.
     */
    public $CacheOnly;

    /**
     * @var bool
     * Gets or Sets a value indicating whether to get document from the cache if exists, otherwise from the web A value indicating whether to get document from the cache if exists, otherwise from the web
     */
    public $UsingCacheIfExists;

    /**
     * @var string
     * Gets or Sets the cache path. If null, no caching mechanism will be used.
     */
    public $CachePath;

    /**
     * @var bool
     * Gets a value indicating if the last document was retrieved from the cache.
     */
    public $FromCache;

    /**
     * @var int
     * Gets the last request duration in milliseconds.
     */
    public $RequestDuration;

    /**
     * @var \System\Uri
     * Gets the URI of the Internet resource that actually responded to the request.
     */
    public $ResponseUri;

    /**
     * @var \System\Net\HttpStatusCode
     * Gets the last request status.
     */
    public $StatusCode;

    /**
     * @var int
     * Gets or Sets the size of the buffer used for memory operations.
     */
    public $StreamBufferSize;

    /**
     * @var bool
     * Gets or Sets a value indicating if cookies will be stored.
     */
    public $UseCookies;

    /**
     * @var bool
     * Gets or sets a value indicating whether redirect should be captured instead of the current location.
     */
    public $CaptureRedirect;

    /**
     * @var string
     * Gets or Sets the User Agent HTTP 1.1 header sent on any webrequest
     */
    public $UserAgent;

    /**
     * @var bool
     * Gets or Sets a value indicating whether the caching mechanisms should be used or not.
     */
    public $UsingCache;

    /**
     * @method \System\Object CreateInstance(string $htmlUrl, string $xsltUrl, \System\Xml\Xsl\XsltArgumentList $xsltArgs, \System\Type $type)
     * @method \System\Object CreateInstance(string $htmlUrl, string $xsltUrl, \System\Xml\Xsl\XsltArgumentList $xsltArgs, \System\Type $type, string $xmlPath)
     * @method void Get(string $url, string $path, \System\Net\WebProxy $proxy, \System\Net\NetworkCredential $credentials)
     * @method void Get(string $url, string $path, string $method)
     * @method void Get(string $url, string $path, \System\Net\WebProxy $proxy, \System\Net\NetworkCredential $credentials, string $method)
     * @method \HtmlAgilityPack\HtmlDocument Load(\System\Uri $uri)
     * @method \HtmlAgilityPack\HtmlDocument Load(string $url, string $proxyHost, int $proxyPort, string $userId, string $password)
     * @method \HtmlAgilityPack\HtmlDocument Load(\System\Uri $uri, string $proxyHost, int $proxyPort, string $userId, string $password)
     * @method \HtmlAgilityPack\HtmlDocument Load(string $url, string $method)
     * @method \HtmlAgilityPack\HtmlDocument Load(\System\Uri $uri, string $method)
     * @method \HtmlAgilityPack\HtmlDocument Load(string $url, string $method, \System\Net\WebProxy $proxy, \System\Net\NetworkCredential $credentials)
     * @method \HtmlAgilityPack\HtmlDocument Load(\System\Uri $uri, string $method, \System\Net\WebProxy $proxy, \System\Net\NetworkCredential $credentials)
     * @method void LoadHtmlAsXml(string $htmlUrl, string $xsltUrl, \System\Xml\Xsl\XsltArgumentList $xsltArgs, \System\Xml\XmlTextWriter $writer)
     * @method void LoadHtmlAsXml(string $htmlUrl, string $xsltUrl, \System\Xml\Xsl\XsltArgumentList $xsltArgs, \System\Xml\XmlTextWriter $writer, string $xmlPath)
     */
    /**
     * Gets the MIME content type for a given path extension.
     * @param string $extension The input path extension.
     * @param string $def The default content type to return if any error occurs.
     * @return string The path extension's MIME content type.
     */
    public static function GetContentTypeForExtension($extension, $def) {}

    /**
     * Gets the path extension for a given MIME content type.
     * @param string $contentType The input MIME content type.
     * @param string $def The default path extension to return if any error occurs.
     * @return string The MIME content type's path extension.
     */
    public static function GetExtensionForContentType($contentType, $def) {}

    /**
     * Creates an instance of the given type from the specified Internet resource.
     * @param string $url The requested URL, such as "http://Myserver/Mypath/Myfile.asp".
     * @param \System\Type $type The requested type.
     * @return \System\Object An newly created instance.
     */
    public function CreateInstance($url, $type) {}

    /**
     * Gets an HTML document from an Internet resource and saves it to the specified file.
     * @param string $url The requested URL, such as "http://Myserver/Mypath/Myfile.asp".
     * @param string $path The location of the file where you want to save the document.
     * @return void
     */
    public function Get($url, $path) {}

    /**
     * Gets the cache file path for a specified url.
     * @param \System\Uri $uri The url fo which to retrieve the cache path. May not be null.
     * @return string The cache file path.
     */
    public function GetCachePath($uri) {}

    /**
     * Gets an HTML document from an Internet resource.
     * @param string $url The requested URL, such as "http://Myserver/Mypath/Myfile.asp".
     * @return \HtmlAgilityPack\HtmlDocument A new HTML document.
     */
    public function Load($url) {}

    /**
     * Loads an HTML document from an Internet resource and saves it to the specified XmlTextWriter.
     * @param string $htmlUrl The requested URL, such as "http://Myserver/Mypath/Myfile.asp".
     * @param \System\Xml\XmlTextWriter $writer The XmlTextWriter to which you want to save to.
     * @return void
     */
    public function LoadHtmlAsXml($htmlUrl, $writer) {}

}
