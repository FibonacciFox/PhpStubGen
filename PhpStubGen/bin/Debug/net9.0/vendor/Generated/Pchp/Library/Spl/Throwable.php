<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.Throwable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Throwable is the base interface for any object that can be thrown via a throw statement in PHP 7, including Error and Exception.
 */
interface Throwable
{
    /**
     * Gets the message.
     * @return string
     */
    public function getMessage();

    /**
     * Gets the exception code.
     * @return int
     */
    public function getCode();

    /**
     * Gets the file in which the exception occurred.
     * @return string
     */
    public function getFile();

    /**
     * Gets the line on which the object was instantiated.
     * @return int
     */
    public function getLine();

    /**
     * Gets the stack trace.
     * @return \Pchp\Core\PhpArray
     */
    public function getTrace();

    /**
     * Gets the stack trace as a string.
     * @return string
     */
    public function getTraceAsString();

    /**
     * Returns the previous Throwable.
     * @return \Pchp\Library\Spl\Throwable
     */
    public function getPrevious();

    /**
     * Gets a string representation of the thrown object.
     * @return string
     */
    public function __toString();

}
