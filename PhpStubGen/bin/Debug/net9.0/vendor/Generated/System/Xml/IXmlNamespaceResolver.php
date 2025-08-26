<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.IXmlNamespaceResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IXmlNamespaceResolver
{
    /**
     * @param string $prefix
     * @return string
     */
    public function LookupNamespace($prefix);

    /**
     * @param string $namespaceName
     * @return string
     */
    public function LookupPrefix($namespaceName);

}
