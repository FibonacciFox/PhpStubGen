<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.MixedCodeDocumentFragmentList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a list of mixed code fragments.
 */
class MixedCodeDocumentFragmentList implements \System\Collections\IEnumerable
{
    /**
     * @var \HtmlAgilityPack\MixedCodeDocument
     * Gets the Document
     */
    public $Doc;

    /**
     * @var int
     * Gets the number of fragments contained in the list.
     */
    public $Count;

    /**
     * Appends a fragment to the list of fragments.
     * @param \HtmlAgilityPack\MixedCodeDocumentFragment $newFragment The fragment to append. May not be null.
     * @return void
     */
    public function Append($newFragment) {}

    /**
     * Gets an enumerator that can iterate through the fragment list.
     * @return \HtmlAgilityPack\MixedCodeDocumentFragmentList\MixedCodeDocumentFragmentEnumerator
     */
    public function GetEnumerator() {}

    /**
     * Prepends a fragment to the list of fragments.
     * @param \HtmlAgilityPack\MixedCodeDocumentFragment $newFragment The fragment to append. May not be null.
     * @return void
     */
    public function Prepend($newFragment) {}

    /**
     * Remove a fragment from the list of fragments. If this fragment was not in the list, an exception will be raised.
     * @param \HtmlAgilityPack\MixedCodeDocumentFragment $fragment The fragment to remove. May not be null.
     * @return void
     */
    public function Remove($fragment) {}

    /**
     * Remove all fragments from the list.
     * @return void
     */
    public function RemoveAll() {}

    /**
     * Remove a fragment from the list of fragments, using its index in the list.
     * @param int $index The index of the fragment to remove.
     * @return void
     */
    public function RemoveAt($index) {}

}
