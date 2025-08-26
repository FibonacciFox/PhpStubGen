<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.TranslatedQualifiedName
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Ecapsulates name of a global constant use or a global function call according to PHP semantics.
 */
class TranslatedQualifiedName extends \System\ValueType
{
    /**
     * @var \Devsense\PHP\Syntax\QualifiedNameRef
     * Translated qualified name.
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     * Original qualified name, can be equal to . Always a valid name.
     */
    public $OriginalName;

    /**
     * @var \Devsense\PHP\Text\Span
     * Span of the element within the source code.
     */
    public $Span;

}
