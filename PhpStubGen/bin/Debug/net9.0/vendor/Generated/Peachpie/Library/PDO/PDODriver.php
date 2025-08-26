<?php
declare(strict_types=1);

namespace Peachpie\Library\PDO;

/**
 * Stub generated from .NET type Peachpie.Library.PDO.PDODriver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PDO driver base class
 */
abstract class PDODriver
{
    /**
     * @var string
     * Gets the driver name (used in DSN)
     */
    public $Name;

    /**
     * @var string
     * Gets the client version.
     */
    public $ClientVersion;

    /**
     * @var \System\Data\Common\DbProviderFactory
     */
    public $DbFactory;

    /**
     * Gets the methods added to the PDO instance when this driver is used. Returns null if the method is not defined.
     * @param string $name
     * @return \Peachpie\Library\PDO\ExtensionMethodDelegate
     */
    public function TryGetExtensionMethod($name) {}

    /**
     * Gets the last insert identifier.
     * @param \Peachpie\Library\PDO\PDO $pdo Reference to corresponding  instance.
     * @param string $name The name.
     * @return string
     */
    public function GetLastInsertId($pdo, $name) {}

    /**
     * Sets  attribute value.
     * @param \Peachpie\Library\PDO\PDO $pdo Containing  object reference.
     * @param bool $stringify Whether to stringify fetched values.
     * @return bool Value indicating the attribute was set successfully.
     */
    public function TrySetStringifyFetches($pdo, $stringify) {}

    /**
     * Quotes a string for use in a query.
     * @param string $str The string.
     * @param \Peachpie\Library\PDO\PDO\PARAM $param The parameter.
     * @return string
     */
    public function Quote($str, $param) {}

    /**
     * Gets the driver specific attribute value
     * @param \Peachpie\Library\PDO\PDO $pdo The pdo.
     * @param int $attribute The attribute.
     * @return \Pchp\Core\PhpValue
     */
    public function GetAttribute($pdo, $attribute) {}

    /**
     * Opens a DataReader.
     * @param \Peachpie\Library\PDO\PDO $pdo The pdo.
     * @param \System\Data\Common\DbCommand $cmd The command.
     * @param \Peachpie\Library\PDO\PDO\PDO_CURSOR $cursor The cursor configuration.
     * @return \System\Data\Common\DbDataReader
     */
    public function OpenReader($pdo, $cmd, $cursor) {}

}
