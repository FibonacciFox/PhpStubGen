<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.IFilterFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implementor of this interface provides filter creation.
 */
interface IFilterFactory
{
    /**
     * Returns the list of filters created by this .
     * @param \Pchp\Core\Context $ctx
     * @return array The list of implemented filters.
     */
    public function GetImplementedFilterNames($ctx);

}
