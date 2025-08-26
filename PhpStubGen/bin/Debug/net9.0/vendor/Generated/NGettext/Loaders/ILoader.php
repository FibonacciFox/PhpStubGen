<?php
declare(strict_types=1);

namespace NGettext\Loaders;

/**
 * Stub generated from .NET type NGettext.Loaders.ILoader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an abstract loader that loads required data to the catalog.
 */
interface ILoader
{
    /**
     * Loads translations to the specified catalog using catalog's culture info.
     * @param \NGettext\Catalog $catalog A catalog instance to load translations to.
     * @return void
     */
    public function Load($catalog);

}
