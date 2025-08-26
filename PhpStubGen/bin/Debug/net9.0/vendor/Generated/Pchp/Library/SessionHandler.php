<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.SessionHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Default file-system based session handler implementation. Implements  to be used in combination with  function.
 */
class SessionHandler implements \Pchp\Library\SessionHandlerInterface, \Pchp\Library\SessionIdInterface, \Pchp\Library\SessionUpdateTimestampHandlerInterface
{
    /**
     * @param string $save_path
     * @param string $session_name
     * @return bool
     */
    public function open($save_path, $session_name) {}

    /**
     * @param string $session_id
     * @return \Pchp\Core\PhpString
     */
    public function read($session_id) {}

    /**
     * @param string $session_id
     * @param \Pchp\Core\PhpString $session_data
     * @return bool
     */
    public function write($session_id, $session_data) {}

    /**
     * @return bool
     */
    public function close() {}

    /**
     * @param string $session_id
     * @return bool
     */
    public function destroy($session_id) {}

    /**
     * @param int $maxlifetime
     * @return bool
     */
    public function gc($maxlifetime) {}

    /**
     * @return string
     */
    public function create_sid() {}

    /**
     * @param string $key
     * @param string $val
     * @return bool
     */
    public function updateTimestamp($key, $val) {}

    /**
     * @param string $key
     * @return bool
     */
    public function validateId($key) {}

}
