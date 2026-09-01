<?php
/**
 * NOTICE OF LICENSE
 *
 * This file is licenced under the Software License Agreement.
 * With the purchase or the installation of the software in your application
 * you accept the licence agreement.
 *
 * You must not modify, adapt or create derivative works of this source code
 *
 * @author    Smart Plugs
 * @copyright 2014-2016 Smart Plugs
 * @license   see in licences directory
 */
class Validate extends ValidateCore
{
	/**
     * VALIDACIÓN ANTI-SPAM (Honeypot + Gmail Dots + Cadenas aleatorias)
     */
    public static function isEmail($email)
    {
        // 1. Validación base de PrestaShop
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // 2. Comprobación del Honeypot (campo 'url' oculto en el formulario)
        if (Tools::getIsset('url') && Tools::getValue('url') !== '') {
            return false;
        }

        $localPart = substr($email, 0, strpos($email, '@'));

        // 3. Bloqueo de Gmail Dots (máximo 3 puntos antes del @)
        if (substr_count($localPart, '.') > 3) {
            return false;
        }

        // 4. Bloqueo de texto aleatorio (6 consonantes seguidas)
        if (preg_match('/[^aeiouy.]{6,}/i', $localPart)) {
            return false;
        }

        // 5. Longitud máxima del usuario del correo
        if (strlen($localPart) > 35) {
            return false;
        }

        return true;
    }

}
