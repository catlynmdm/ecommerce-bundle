<?php
declare(strict_types=1);

/**
 * Fields Summary:
 * - label [input]
 * - field [indexFieldSelection]
 * - preSelect [input]
 * - scriptPath [input]
 */

namespace Catlyn\Model\DataObject\Fieldcollection\Data;

use Catlyn\Model\DataObject;
use Catlyn\Model\DataObject\PreGetValueHookInterface;

class FilterInputfield extends \Catlyn\EcommerceBundle\Model\AbstractFilterDefinitionType
{
protected string $type = "FilterInputfield";
protected ?string $label;
protected ?\Catlyn\EcommerceBundle\CoreExtensions\ObjectData\IndexFieldSelection $field;
protected ?string $preSelect;
protected ?string $scriptPath;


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
* Get preSelect - PreSelect
* @return string|null
*/
public function getPreSelect(): ?string
{
	$data = $this->preSelect;
	if ($data instanceof \Catlyn\Model\DataObject\Data\EncryptedField) {
		return $data->getPlain();
	}

	return $data;
}

/**
* Set preSelect - PreSelect
* @param string|null $preSelect
* @return $this
*/
public function setPreSelect(?string $preSelect): static
{
	$this->preSelect = $preSelect;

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

}

