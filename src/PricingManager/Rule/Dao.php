<?php

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PricingManager\Rule;

use Catlyn\EcommerceBundle\PricingManager\Rule;
use Catlyn\Db\Helper;
use Catlyn\Model\Dao\AbstractDao;
use Catlyn\Model\Exception\NotFoundException;

/**
 * @internal
 *
 * @property Rule $model
 */
class Dao extends AbstractDao
{
    const TABLE_NAME = 'ecommerceframework_pricing_rule';

    /**
     * Contains all valid columns in the database table
     *
     */
    protected array $validColumns = [];

    protected array $fieldsToSave = ['name', 'label', 'description', 'behavior', 'active', 'prio', 'condition', 'actions'];

    protected array $localizedFields = ['label', 'description'];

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
        if (empty($classRaw)) {
            throw new NotFoundException('pricing rule ' . $id . ' not found.');
        }
        $this->assignVariablesToModel($classRaw);
    }

    /**
     * Create a new record for the object in database
     */
    public function create(): void
    {
        // insert the whole row: strict SQL mode refuses NOT NULL columns without a value
        $this->db->insert(self::TABLE_NAME, Helper::quoteDataIdentifiers($this->db, $this->collectData()));
        $this->model->setId((int) $this->db->lastInsertId());
    }

    /**
     * Save object to database
     *
     */
    public function save(): void
    {
        $this->db->transactional(function () {
            if (!$this->model->getId()) {
                $this->create();

                return;
            }

            $this->update();
        });

    }

    public function update(): void
    {
        $this->db->update(self::TABLE_NAME, Helper::quoteDataIdentifiers($this->db, $this->collectData()), ['id' => $this->model->getId()]);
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

                if (in_array($field, $this->localizedFields)) {
                    // handle localized Fields
                    $localizedValues = [];
                    foreach (\Catlyn\Tool::getValidLanguages() as $lang) {
                        $localizedValues[$lang] = $value = $this->model->$getter($lang);
                    }
                    $value = $localizedValues;
                } else {
                    // normal case
                    $value = $this->model->$getter();
                }

                if (is_array($value) || is_object($value)) {
                    $value = serialize($value);
                } elseif (is_bool($value)) {
                    $value = (int)$value;
                } elseif ($value === null && in_array($field, ['condition', 'actions'], true)) {
                    // NOT NULL columns; an empty string reads back as "no condition"
                    $value = '';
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
