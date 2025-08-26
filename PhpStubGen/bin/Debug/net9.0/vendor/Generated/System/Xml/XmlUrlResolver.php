<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.XmlUrlResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XmlUrlResolver extends \System\Xml\XmlResolver
{
    /**
     * @var \System\Net\ICredentials
     */
    public $Credentials;

    /**
     * @var \System\Net\IWebProxy
     */
    public $Proxy;

    /**
     * @var \System\Net\Cache\RequestCachePolicy
     */
    public $CachePolicy;

    /**
     * @param \System\Uri $absoluteUri
     * @param string $role
     * @param \System\Type $ofObjectToReturn
     * @return \System\Object
     */
    public function GetEntity($absoluteUri, $role, $ofObjectToReturn) {}

    /**
     * @param \System\Uri $baseUri
     * @param string $relativeUri
     * @return \System\Uri
     */
    public function ResolveUri($baseUri, $relativeUri) {}

}
