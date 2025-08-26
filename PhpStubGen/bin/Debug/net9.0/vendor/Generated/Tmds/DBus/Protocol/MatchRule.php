<?php
declare(strict_types=1);

namespace Tmds\DBus\Protocol;

/**
 * Stub generated from .NET type Tmds.DBus.Protocol.MatchRule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MatchRule
{
    /**
     * @var string
     */
    public $Sender;

    /**
     * @var string
     */
    public $Interface;

    /**
     * @var string
     */
    public $Member;

    /**
     * @var string
     */
    public $Path;

    /**
     * @var string
     */
    public $PathNamespace;

    /**
     * @var string
     */
    public $Destination;

    /**
     * @var string
     */
    public $Arg0;

    /**
     * @var string
     */
    public $Arg0Path;

    /**
     * @var string
     */
    public $Arg0Namespace;

    /**
     * @return string
     */
    public function ToString() {}

}
