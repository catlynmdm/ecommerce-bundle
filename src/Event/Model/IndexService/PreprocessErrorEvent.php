<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Event\Model\IndexService;

use Symfony\Contracts\EventDispatcher\Event;

class PreprocessErrorEvent extends Event
{
    protected \Throwable $exception;

    protected bool $throwException;

    protected int $subObjectId;

    /**
     * PreprocessErrorEvent constructor.
     *
     */
    public function __construct(\Throwable $exception, bool $throwException = true, int $subObjectId = 0)
    {
        $this->exception = $exception;
        $this->throwException = $throwException;
        $this->subObjectId = $subObjectId;
    }

    public function getException(): \Throwable
    {
        return $this->exception;
    }

    public function setThrowException(bool $throwException): void
    {
        $this->throwException = $throwException;
    }

    public function doThrowException(): bool
    {
        return $this->throwException;
    }

    public function getSubObjectId(): int
    {
        return $this->subObjectId;
    }

    public function setSubObjectId(int $subObjectId): void
    {
        $this->subObjectId = $subObjectId;
    }
}
