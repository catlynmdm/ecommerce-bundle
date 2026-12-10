<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\VoucherService\TokenManager;

use Knp\Component\Pager\PaginatorInterface;
use Catlyn\EcommerceBundle\Exception\InvalidConfigException;
use Catlyn\EcommerceBundle\Model\AbstractVoucherTokenType;

class TokenManagerFactory implements TokenManagerFactoryInterface
{
    /**
     * @var TokenManagerInterface[]
     */
    private array $tokenManagers = [];

    public function __construct(private array $mapping, protected PaginatorInterface $paginator)
    {
    }

    public function getTokenManager(AbstractVoucherTokenType $configuration): TokenManagerInterface
    {
        $id = $configuration->getObject()->getId();
        $type = $configuration->getType();

        if (isset($this->tokenManagers[$id])) {
            return $this->tokenManagers[$id];
        }

        if (!isset($this->mapping[$type])) {
            throw new InvalidConfigException(sprintf('Token Manager for type %s is not defined.', $type));
        }

        $tokenManagerClass = $this->mapping[$type];
        $this->tokenManagers[$id] = new $tokenManagerClass($configuration, $this->paginator);

        return $this->tokenManagers[$id];
    }
}
