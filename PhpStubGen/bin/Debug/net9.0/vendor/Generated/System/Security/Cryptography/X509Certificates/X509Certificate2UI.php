<?php
declare(strict_types=1);

namespace System\Security\Cryptography\X509Certificates;

/**
 * Stub generated from .NET type System.Security.Cryptography.X509Certificates.X509Certificate2UI
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Displays user interface dialogs that allow you to select and view X.509 certificates. This class cannot be inherited.
 */
class X509Certificate2UI
{
    /**
     * @method void DisplayCertificate(\System\Security\Cryptography\X509Certificates\X509Certificate2 $certificate, \System\IntPtr $hwndParent)
     * @method \System\Security\Cryptography\X509Certificates\X509Certificate2Collection SelectFromCollection(\System\Security\Cryptography\X509Certificates\X509Certificate2Collection $certificates, string $title, string $message, \System\Security\Cryptography\X509Certificates\X509SelectionFlag $selectionFlag, \System\IntPtr $hwndParent)
     */
    /**
     * Displays a dialog box that contains the properties of an X.509 certificate and its associated certificate chain.
     * @param \System\Security\Cryptography\X509Certificates\X509Certificate2 $certificate The X.509 certificate to display.
     * @return void
     */
    public static function DisplayCertificate($certificate) {}

    /**
     * Displays a dialog box for selecting an X.509 certificate from a certificate collection.
     * @param \System\Security\Cryptography\X509Certificates\X509Certificate2Collection $certificates A collection of X.509 certificates to select from.
     * @param string $title The title of the dialog box.
     * @param string $message A descriptive message to guide the user.  The message is displayed in the dialog box.
     * @param \System\Security\Cryptography\X509Certificates\X509SelectionFlag $selectionFlag One of the  values that specifies whether single or multiple selections are allowed.
     * @return \System\Security\Cryptography\X509Certificates\X509Certificate2Collection An  object that contains the selected certificate or certificates.
     */
    public static function SelectFromCollection($certificates, $title, $message, $selectionFlag) {}

}
