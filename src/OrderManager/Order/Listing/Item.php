<?php
declare(strict_types=1);

/**
 * Pimcore
 *
 * This source file is available under two different licenses:
 * - GNU General Public License version 3 (GPLv3)
 * - Pimcore Commercial License (PCL)
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 *  @copyright  Copyright (c) Pimcore GmbH (http://www.pimcore.org)
 *  @license    http://www.pimcore.org/license     GPLv3 and PCL
 */

namespace Catlyn\EcommerceBundle\OrderManager\Order\Listing;

use Catlyn\EcommerceBundle\Model\AbstractOrder as Order;
use Catlyn\EcommerceBundle\Model\AbstractOrderItem as OrderItem;
use Catlyn\EcommerceBundle\OrderManager\AbstractOrderListItem;
use Catlyn\EcommerceBundle\OrderManager\OrderListItemInterface;
use Catlyn\Model\DataObject\Concrete;

class Item extends AbstractOrderListItem implements OrderListItemInterface
{
    public function getId(): int
    {
        return $this->resultRow['Id'];
    }

    /**
     * @throws \Exception
     */
    public function __call(string $method, array $args): mixed
    {
        $field = substr($method, 3);
        if (substr($method, 0, 3) == 'get' && array_key_exists($field, $this->resultRow)) {
            return $this->resultRow[$field];
        }

        $object = $this->reference();
        if ($object) {
            return call_user_func_array([$object, $method], $args);
        }

        throw new \Exception("Object with {$this->getId()} not found.");
    }

    public function reference(): OrderItem|Order|null
    {
        $object = Concrete::getById($this->getId());

        if ($object instanceof Order || $object instanceof OrderItem) {
            return $object;
        }

        return null;
    }
}
