<?php
declare(strict_types=1);

namespace Mvp\Xml\Common\XPath;

/**
 * Stub generated from .NET type Mvp.Xml.Common.XPath.XPathCache
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XPathCache
{
    /**
     * @method \System\Object Evaluate(string $expression, \System\Xml\XPath\XPathNavigator $source, array $variables)
     * @method \System\Object Evaluate(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Xml\XmlNamespaceManager $context)
     * @method \System\Object Evaluate(string $expression, \System\Xml\XPath\XPathNavigator $source, array $prefixes)
     * @method \System\Object Evaluate(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Xml\XmlNamespaceManager $context, array $variables)
     * @method \System\Object Evaluate(string $expression, \System\Xml\XPath\XPathNavigator $source, array $prefixes, array $variables)
     * @method \System\Xml\XPath\XPathNodeIterator Select(string $expression, \System\Xml\XPath\XPathNavigator $source, array $variables)
     * @method \System\Xml\XPath\XPathNodeIterator Select(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Xml\XmlNamespaceManager $context)
     * @method \System\Xml\XPath\XPathNodeIterator Select(string $expression, \System\Xml\XPath\XPathNavigator $source, array $prefixes)
     * @method \System\Xml\XPath\XPathNodeIterator Select(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Xml\XmlNamespaceManager $context, array $variables)
     * @method \System\Xml\XPath\XPathNodeIterator Select(string $expression, \System\Xml\XPath\XPathNavigator $source, array $prefixes, array $variables)
     * @method \System\Xml\XPath\XPathNodeIterator SelectSorted(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType)
     * @method \System\Xml\XPath\XPathNodeIterator SelectSorted(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Object $sortExpression, \System\Collections\IComparer $comparer, array $variables)
     * @method \System\Xml\XPath\XPathNodeIterator SelectSorted(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType, array $variables)
     * @method \System\Xml\XPath\XPathNodeIterator SelectSorted(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType, \System\Xml\XmlNamespaceManager $context)
     * @method \System\Xml\XPath\XPathNodeIterator SelectSorted(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Object $sortExpression, \System\Collections\IComparer $comparer, array $prefixes)
     * @method \System\Xml\XPath\XPathNodeIterator SelectSorted(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType, array $prefixes)
     * @method \System\Xml\XPath\XPathNodeIterator SelectSorted(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType, \System\Xml\XmlNamespaceManager $context, array $variables)
     * @method \System\Xml\XPath\XPathNodeIterator SelectSorted(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Object $sortExpression, \System\Collections\IComparer $comparer, \System\Xml\XmlNamespaceManager $context, array $variables)
     * @method \System\Xml\XPath\XPathNodeIterator SelectSorted(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType, array $prefixes, array $variables)
     * @method \System\Xml\XPath\XPathNodeIterator SelectSorted(string $expression, \System\Xml\XPath\XPathNavigator $source, \System\Object $sortExpression, \System\Collections\IComparer $comparer, array $prefixes, array $variables)
     * @method \System\Xml\XmlNodeList SelectNodes(string $expression, \System\Xml\XmlNode $source, array $variables)
     * @method \System\Xml\XmlNodeList SelectNodes(string $expression, \System\Xml\XmlNode $source, \System\Xml\XmlNamespaceManager $context)
     * @method \System\Xml\XmlNodeList SelectNodes(string $expression, \System\Xml\XmlNode $source, array $prefixes)
     * @method \System\Xml\XmlNodeList SelectNodes(string $expression, \System\Xml\XmlNode $source, \System\Xml\XmlNamespaceManager $context, array $variables)
     * @method \System\Xml\XmlNodeList SelectNodes(string $expression, \System\Xml\XmlNode $source, array $prefixes, array $variables)
     * @method \System\Xml\XmlNodeList SelectNodesSorted(string $expression, \System\Xml\XmlNode $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType)
     * @method \System\Xml\XmlNodeList SelectNodesSorted(string $expression, \System\Xml\XmlNode $source, \System\Object $sortExpression, \System\Collections\IComparer $comparer, array $variables)
     * @method \System\Xml\XmlNodeList SelectNodesSorted(string $expression, \System\Xml\XmlNode $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType, array $variables)
     * @method \System\Xml\XmlNodeList SelectNodesSorted(string $expression, \System\Xml\XmlNode $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType, \System\Xml\XmlNamespaceManager $context)
     * @method \System\Xml\XmlNodeList SelectNodesSorted(string $expression, \System\Xml\XmlNode $source, \System\Object $sortExpression, \System\Collections\IComparer $comparer, array $prefixes)
     * @method \System\Xml\XmlNodeList SelectNodesSorted(string $expression, \System\Xml\XmlNode $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType, array $prefixes)
     * @method \System\Xml\XmlNodeList SelectNodesSorted(string $expression, \System\Xml\XmlNode $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType, \System\Xml\XmlNamespaceManager $context, array $variables)
     * @method \System\Xml\XmlNodeList SelectNodesSorted(string $expression, \System\Xml\XmlNode $source, \System\Object $sortExpression, \System\Collections\IComparer $comparer, \System\Xml\XmlNamespaceManager $context, array $variables)
     * @method \System\Xml\XmlNodeList SelectNodesSorted(string $expression, \System\Xml\XmlNode $source, \System\Object $sortExpression, \System\Xml\XPath\XmlSortOrder $order, \System\Xml\XPath\XmlCaseOrder $caseOrder, string $lang, \System\Xml\XPath\XmlDataType $dataType, array $prefixes, array $variables)
     * @method \System\Xml\XmlNodeList SelectNodesSorted(string $expression, \System\Xml\XmlNode $source, \System\Object $sortExpression, \System\Collections\IComparer $comparer, array $prefixes, array $variables)
     * @method \System\Xml\XmlNode SelectSingleNode(string $expression, \System\Xml\XmlNode $source, array $variables)
     * @method \System\Xml\XmlNode SelectSingleNode(string $expression, \System\Xml\XmlNode $source, \System\Xml\XmlNamespaceManager $context)
     * @method \System\Xml\XmlNode SelectSingleNode(string $expression, \System\Xml\XmlNode $source, array $prefixes)
     * @method \System\Xml\XmlNode SelectSingleNode(string $expression, \System\Xml\XmlNode $source, \System\Xml\XmlNamespaceManager $context, array $variables)
     * @method \System\Xml\XmlNode SelectSingleNode(string $expression, \System\Xml\XmlNode $source, array $prefixes, array $variables)
     */
    /**
     * @param string $expression
     * @param \System\Xml\XPath\XPathNavigator $source
     * @return \System\Object
     */
    public static function Evaluate($expression, $source) {}

    /**
     * @param string $expression
     * @param \System\Xml\XPath\XPathNavigator $source
     * @return \System\Xml\XPath\XPathNodeIterator
     */
    public static function Select($expression, $source) {}

    /**
     * @param string $expression
     * @param \System\Xml\XPath\XPathNavigator $source
     * @param \System\Object $sortExpression
     * @param \System\Collections\IComparer $comparer
     * @return \System\Xml\XPath\XPathNodeIterator
     */
    public static function SelectSorted($expression, $source, $sortExpression, $comparer) {}

    /**
     * @param string $expression
     * @param \System\Xml\XmlNode $source
     * @return \System\Xml\XmlNodeList
     */
    public static function SelectNodes($expression, $source) {}

    /**
     * @param string $expression
     * @param \System\Xml\XmlNode $source
     * @param \System\Object $sortExpression
     * @param \System\Collections\IComparer $comparer
     * @return \System\Xml\XmlNodeList
     */
    public static function SelectNodesSorted($expression, $source, $sortExpression, $comparer) {}

    /**
     * @param string $expression
     * @param \System\Xml\XmlNode $source
     * @return \System\Xml\XmlNode
     */
    public static function SelectSingleNode($expression, $source) {}

}
