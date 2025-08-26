<?php
declare(strict_types=1);

namespace NGettext\Loaders;

/**
 * Stub generated from .NET type NGettext.Loaders.MoLoader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A catalog loader that loads data from files in the GNU/Gettext MO file format.
 */
class MoLoader implements \NGettext\Loaders\ILoader
{
    /**
     * @var \NGettext\Plural\IPluralRuleGenerator
     * Gets a current plural generator instance.
     */
    public $PluralRuleGenerator;

    /**
     * @var \NGettext\Loaders\MoFileParser
     * Gets a MO file format parser instance.
     */
    public $Parser;

    /**
     * Loads translations to the specified catalog using catalog's culture info.
     * @param \NGettext\Catalog $catalog A catalog instance to load translations to.
     * @return void
     */
    public function Load($catalog) {}

}
