<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Model;

use Catlyn\EcommerceBundle\CoreExtensions\ObjectData\IndexFieldSelection;

/**
 * Abstract base class for filter definition type field collections
 */
abstract class AbstractFilterDefinitionType extends \Catlyn\Model\DataObject\Fieldcollection\Data\AbstractData
{
    protected array $metaData = [];

    public function getMetaData(): array
    {
        return $this->metaData;
    }

    public function setMetaData(array $metaData): static
    {
        $this->metaData = $metaData;

        return $this;
    }

    abstract public function getLabel(): ?string;

    abstract public function getField(): string|IndexFieldSelection|null;

    abstract public function getScriptPath(): ?string;

    public function getRequiredFilterField(): string
    {
        return '';
    }
}
