<?php

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CartManager\Cart;

use Catlyn\EcommerceBundle\CartManager\Cart;
use Catlyn\Model\Exception\NotFoundException;

/**
 * @internal
 *
 * @property Cart $model
 */
class Dao extends \Catlyn\Model\Dao\AbstractDao
{
    const TABLE_NAME = 'ecommerceframework_cart';

    /**
     * Contains all valid columns in the database table
     *
     */
    protected array $validColumns = [];

    protected array $fieldsToSave = ['name', 'userid', 'creationDateTimestamp', 'modificationDateTimestamp'];

    /**
     * Get the valid columns from the database
     *
     */
    public function init(): void
    {
        $this->validColumns = $this->getValidTableColumns(self::TABLE_NAME);
    }

    /**
     *
     * @throws NotFoundException
     */
    public function getById(int $id): void
    {
        $classRaw = $this->db->fetchAssociative('SELECT * FROM ' . self::TABLE_NAME . ' WHERE id = ?', [$id]);
        if (empty($classRaw['id'])) {
            throw new NotFoundException('Cart ' . $id . ' not found.');
        }
        $this->assignVariablesToModel($classRaw);
    }

    public function create(): void
    {
        // insert the whole row: strict SQL mode refuses NOT NULL columns without a value
        $this->db->insert(self::TABLE_NAME, $this->collectData());
        $this->model->setId($this->db->lastInsertId());
    }

    public function save(): void
    {
        if (!$this->model->getId()) {
            $this->create();

            return;
        }

        $this->update();
    }

    public function update(): void
    {
        $this->db->update(self::TABLE_NAME, $this->collectData(), ['id' => $this->model->getId()]);
    }

    /**
     * The row of the model: the fields to save, serialized where needed.
     *
     * @return array<string, mixed>
     */
    private function collectData(): array
    {
        $data = [];
        foreach ($this->fieldsToSave as $field) {
            if (in_array($field, $this->validColumns)) {
                $getter = 'get' . ucfirst($field);
                $value = $this->model->$getter();

                if (is_array($value) || is_object($value)) {
                    $value = serialize($value);
                } elseif (is_bool($value)) {
                    $value = (int)$value;
                } elseif ($value === null && in_array($field, ['creationDateTimestamp', 'modificationDateTimestamp'], true)) {
                    // NOT NULL columns
                    $value = time();
                }
                $data[$field] = $value;
            }
        }

        return $data;
    }

    /**
     * Deletes object from database
     *
     */
    public function delete(): void
    {
        $this->db->delete(self::TABLE_NAME, ['id' => $this->model->getId()]);
    }

    public function setFieldsToSave(array $fields): void
    {
        $this->fieldsToSave = $fields;
    }
}
