<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.PHPDocBlock
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Default implementation of documentary comment element.
 */
class PHPDocBlock extends \Devsense\PHP\Syntax\Ast\LangElement implements \Devsense\PHP\Ast\DocBlock\IDocBlock
{
    /**
     * @var \Devsense\PHP\Text\Span
     * Extent span.
     */
    public $Extent;

    /**
     * @var \Devsense\PHP\Ast\DocBlock\IDocEntry
     */
    public $Entries;

    /**
     * @var string
     */
    public $Summary;

    /**
     * @var string
     * Reconstructs PHPDoc block from parsed elements, including comment tags.
     */
    public $PHPDocPreview;

    /**
     * Returns summary of PHPDoc.
     * @return string
     */
    public function ToString() {}

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return \Devsense\PHP\Text\Span
     */
    public function get_Extent() {}

    /**
     * @param \Devsense\PHP\Text\Span $value
     * @return void
     */
    public function set_Extent($value) {}

    /**
     * @return string
     */
    public function get_Summary() {}

    /**
     * Gets value indicating the doc block has a non-empty summary text.
     * @return bool
     */
    public function HasSummary() {}

    /**
     * @return \Devsense\PHP\Ast\DocBlock\IDocEntry
     */
    public function get_Entries() {}

}
