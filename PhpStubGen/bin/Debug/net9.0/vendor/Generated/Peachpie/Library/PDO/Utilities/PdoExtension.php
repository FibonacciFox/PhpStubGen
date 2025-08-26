<?php
declare(strict_types=1);

namespace Peachpie\Library\PDO\Utilities;

/**
 * Stub generated from .NET type Peachpie.Library.PDO.Utilities.PdoExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods to .
 */
abstract class PdoExtension
{
    /**
     * Gets last created command.
     * @param \Peachpie\Library\PDO\PDO $pdo
     * @return \System\Data\Common\DbCommand
     */
    public static function GetCurrentCommand($pdo) {}

    /**
     * Creates command using provided PDO driver.
     * @param \Peachpie\Library\PDO\PDO $pdo
     * @param string $statement
     * @return \System\Data\Common\DbCommand
     */
    public static function CreateCommand($pdo, $statement) {}

    /**
     * Closes pending data reader if any.
     * @param \Peachpie\Library\PDO\PDO $pdo
     * @return void
     */
    public static function ClosePendingReader($pdo) {}

}
