<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Exception;

/**
 * Serialized data could not be restored safely: it is broken or holds a class that is not allowed.
 */
class UnserializeException extends AbstractEcommerceException
{
}
