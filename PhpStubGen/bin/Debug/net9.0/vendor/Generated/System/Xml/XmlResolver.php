<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.XmlResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XmlResolver
{
    /**
     * @var \System\Net\ICredentials
     */
    public $Credentials;

    /**
     * @var \System\Xml\XmlResolver
     */
    public static $FileSystemResolver;

    /**
     * @var \System\Xml\XmlResolver
     */
    public static $ThrowingResolver;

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

    /**
     * @param \System\Uri $absoluteUri
     * @param \System\Type $type
     * @return bool
     */
    public function SupportsType($absoluteUri, $type) {}

}
