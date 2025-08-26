<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeCompileUnit
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a container for a CodeDOM program graph.
 */
class CodeCompileUnit extends \System\CodeDom\CodeObject
{
    /**
     * @var \System\CodeDom\CodeNamespaceCollection
     * Gets the collection of namespaces.
     */
    public $Namespaces;

    /**
     * @var \System\Collections\Specialized\StringCollection
     * Gets the referenced assemblies.
     */
    public $ReferencedAssemblies;

    /**
     * @var \System\CodeDom\CodeAttributeDeclarationCollection
     * Gets a collection of custom attributes for the generated assembly.
     */
    public $AssemblyCustomAttributes;

    /**
     * @var \System\CodeDom\CodeDirectiveCollection
     * Gets a  object containing start directives.
     */
    public $StartDirectives;

    /**
     * @var \System\CodeDom\CodeDirectiveCollection
     * Gets a  object containing end directives.
     */
    public $EndDirectives;

}
