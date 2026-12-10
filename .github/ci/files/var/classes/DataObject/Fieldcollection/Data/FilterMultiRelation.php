<?php
declare(strict_types=1);

/**
 * Fields Summary:
 * - label [input]
 * - field [indexFieldSelection]
 * - useAndCondition [checkbox]
 * - scriptPath [input]
 * - availableRelations [manyToManyObjectRelation]
 */

namespace Catlyn\Model\DataObject\Fieldcollection\Data;

use Catlyn\Model\DataObject;
use Catlyn\Model\DataObject\PreGetValueHookInterface;

class FilterMultiRelation extends \Catlyn\EcommerceBundle\Model\AbstractFilterDefinitionType
{
protected string $type = "FilterMultiRelation";
protected ?string $label;
protected ?\Catlyn\EcommerceBundle\CoreExtensions\ObjectData\IndexFieldSelection $field;
protected ?bool $useAndCondition;
protected ?string $scriptPath;
protected array $availableRelations;


/**
* Get label - Label
* @return string|null
*/
public function getLabel(): ?string
{
	$data = $this->label;
	if ($data instanceof \Catlyn\Model\DataObject\Data\EncryptedField) {
		return $data->getPlain();
	}

	return $data;
}

/**
* Set label - Label
* @param string|null $label
* @return $this
*/
public function setLabel(?string $label): static
{
	$this->label = $label;

	return $this;
}

/**
* Get field - Field
* @return \Catlyn\EcommerceBundle\CoreExtensions\ObjectData\IndexFieldSelection|null
*/
public function getField(): ?\Catlyn\EcommerceBundle\CoreExtensions\ObjectData\IndexFieldSelection
{
	$data = $this->field;
	if ($data instanceof \Catlyn\Model\DataObject\Data\EncryptedField) {
		return $data->getPlain();
	}

	return $data;
}

/**
* Set field - Field
* @param \Catlyn\EcommerceBundle\CoreExtensions\ObjectData\IndexFieldSelection|null $field
* @return $this
*/
public function setField(?\Catlyn\EcommerceBundle\CoreExtensions\ObjectData\IndexFieldSelection $field): static
{
	$this->field = $field;

	return $this;
}

/**
* Get useAndCondition - Use And Condition
* @return bool|null
*/
public function getUseAndCondition(): ?bool
{
	$data = $this->useAndCondition;
	if ($data instanceof \Catlyn\Model\DataObject\Data\EncryptedField) {
		return $data->getPlain();
	}

	return $data;
}

/**
* Set useAndCondition - Use And Condition
* @param bool|null $useAndCondition
* @return $this
*/
public function setUseAndCondition(?bool $useAndCondition): static
{
	$this->useAndCondition = $useAndCondition;

	return $this;
}

/**
* Get scriptPath - Script Path
* @return string|null
*/
public function getScriptPath(): ?string
{
	$data = $this->scriptPath;
	if ($data instanceof \Catlyn\Model\DataObject\Data\EncryptedField) {
		return $data->getPlain();
	}

	return $data;
}

/**
* Set scriptPath - Script Path
* @param string|null $scriptPath
* @return $this
*/
public function setScriptPath(?string $scriptPath): static
{
	$this->scriptPath = $scriptPath;

	return $this;
}

/**
* Get availableRelations - Available Relations
* @return \Catlyn\Model\DataObject\AbstractObject[]
*/
public function getAvailableRelations(): array
{
	$container = $this;
	/** @var \Catlyn\Model\DataObject\ClassDefinition\Data\ManyToManyObjectRelation $fd */
	$fd = $this->getDefinition()->getFieldDefinition("availableRelations");
	$data = $fd->preGetData($container);
	if ($data instanceof \Catlyn\Model\DataObject\Data\EncryptedField) {
		return $data->getPlain();
	}

	return $data;
}

/**
* Set availableRelations - Available Relations
* @param \Catlyn\Model\DataObject\AbstractObject[] $availableRelations
* @return $this
*/
public function setAvailableRelations(?array $availableRelations): static
{
	/** @var \Catlyn\Model\DataObject\ClassDefinition\Data\ManyToManyObjectRelation $fd */
	$fd = $this->getDefinition()->getFieldDefinition("availableRelations");
	$hideUnpublished = \Catlyn\Model\DataObject\Concrete::getHideUnpublished();
	\Catlyn\Model\DataObject\Concrete::setHideUnpublished(false);
	$currentData = $this->getAvailableRelations();
	\Catlyn\Model\DataObject\Concrete::setHideUnpublished($hideUnpublished);
	$isEqual = $fd->isEqual($currentData, $availableRelations);
	if (!$isEqual) {
		$this->markFieldDirty("availableRelations", true);
	}
	$this->availableRelations = $fd->preSetData($this, $availableRelations);
	return $this;
}

}

