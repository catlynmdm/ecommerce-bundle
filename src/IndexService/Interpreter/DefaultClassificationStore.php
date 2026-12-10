<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\IndexService\Interpreter;

use Catlyn\Model\DataObject\Classificationstore;

class DefaultClassificationStore implements InterpreterInterface
{
    /**
     * @param Classificationstore|null $value
     *
     * @throws \Exception
     */
    public function interpret(mixed $value, ?array $config = null): ?array
    {
        if (!$value instanceof Classificationstore) {
            return null;
        }

        $data = [
            'values' => [],
            'keys' => [],
        ];

        foreach ($this->getAllKeysFromStore($value) as $groupId => $groupItem) {
            foreach ($groupItem as $keyId => $item) {
                if (!isset($data['values'][$keyId])) {
                    $data['values'][$keyId] = [];
                }

                $keyValue = $value->getLocalizedKeyValue($groupId, $keyId, 'en');

                // Ensure that we store all values as array of strings
                $keyValues = is_array($keyValue) ? $keyValue : [$keyValue];
                $data['values'][$keyId] = array_map(fn ($val) => (string) $val, $keyValues);
                $data['keys'][$keyId] = $keyId;
            }
        }

        $data['keys'] = array_values($data['keys']);

        return $data;
    }

    /**
     * Get all keys from objects store - including inherited information
     *
     *
     */
    public function getAllKeysFromStore(Classificationstore $store): array
    {
        if ($store->getClass()->getAllowInherit()) {
            $items = [];

            //TODO eventually cache that information
            /** @var \Catlyn\Model\DataObject\ClassDefinition\Data\Classificationstore $fieldDefinition */
            $fieldDefinition = $store->getClass()->getFieldDefinition($store->getFieldname());
            $activeGroupIds = $fieldDefinition->recursiveGetActiveGroupsIds($store->getObject());

            foreach ($activeGroupIds as $groupId => $enabled) {
                if (!$enabled) {
                    continue;
                }

                $relation = new Classificationstore\KeyGroupRelation\Listing();
                $relation->setCondition('groupId = ' . $relation->quote($groupId));
                $relation = $relation->load();
                foreach ($relation as $key) {
                    $keyId = $key->getKeyId();
                    $items[$groupId][$keyId] = $keyId;
                }
            }

            return $items;
        }

        return $store->getItems();
    }
}
