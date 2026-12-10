<?php
declare(strict_types=1);

/**
 * Inheritance: no
 * Variants: no
 *
 * Fields Summary:
 * - taxEntryCombinationType [select]
 * - taxEntries [fieldcollections]
 */

namespace Catlyn\Model\DataObject;

use Catlyn\Model\DataObject\Exception\InheritanceParentNotFoundException;
use Catlyn\Model\DataObject\PreGetValueHookInterface;

/**
* @method static \Catlyn\Model\DataObject\OnlineShopTaxClass\Listing getList(array $config = [])
* @method static \Catlyn\Model\DataObject\OnlineShopTaxClass\Listing|\Catlyn\Model\DataObject\OnlineShopTaxClass|null getByTaxEntryCombinationType(mixed $value, ?int $limit = null, int $offset = 0, ?array $objectTypes = null)
*/

class OnlineShopTaxClass extends Concrete
{
protected $classId = "EF_OSTC";
protected $className = "OnlineShopTaxClass";
protected ?string $taxEntryCombinationType = null;
protected ?Fieldcollection $taxEntries = null;


public static function create(array $values = []): static
{
	$object = new static();
	$object->setValues($values);
	return $object;
}

/**
* Get taxEntryCombinationType - Tax Entry Combination Type
* @return string|null
*/
public function getTaxEntryCombinationType(): ?string
{
	if ($this instanceof PreGetValueHookInterface && !\Catlyn::inAdmin()) {
		$preValue = $this->preGetValue("taxEntryCombinationType");
		if ($preValue !== null) {
			return $preValue;
		}
	}

	$data = $this->taxEntryCombinationType;

	if ($data instanceof \Catlyn\Model\DataObject\Data\EncryptedField) {
		return $data->getPlain();
	}

	return $data;
}

/**
* Set taxEntryCombinationType - Tax Entry Combination Type
* @param string|null $taxEntryCombinationType
* @return $this
*/
public function setTaxEntryCombinationType(?string $taxEntryCombinationType): static
{
	$this->taxEntryCombinationType = $taxEntryCombinationType;

	return $this;
}

    public function getTaxEntries(): ?Fieldcollection
{
	if ($this instanceof PreGetValueHookInterface && !\Catlyn::inAdmin()) {
		$preValue = $this->preGetValue("taxEntries");
		if ($preValue !== null) {
			return $preValue;
		}
	}

	$data = $this->getClass()->getFieldDefinition("taxEntries")->preGetData($this);
	return $data;
}

/**
* Set taxEntries - Tax Entries
* @param \Catlyn\Model\DataObject\Fieldcollection|null $taxEntries
* @return $this
*/
public function setTaxEntries(?\Catlyn\Model\DataObject\Fieldcollection $taxEntries): static
{
	/** @var \Catlyn\Model\DataObject\ClassDefinition\Data\Fieldcollections $fd */
	$fd = $this->getClass()->getFieldDefinition("taxEntries");
	$this->taxEntries = $fd->preSetData($this, $taxEntries);
	return $this;
}

}

