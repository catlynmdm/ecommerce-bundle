<?php
declare(strict_types=1);

/**
 * Inheritance: no
 * Variants: no
 *
 * Fields Summary:
 * - tokenId [numeric]
 * - token [input]
 * - voucherSeries [manyToOneRelation]
 */

namespace Catlyn\Model\DataObject;

use Catlyn\Model\DataObject\Exception\InheritanceParentNotFoundException;
use Catlyn\Model\DataObject\PreGetValueHookInterface;
use Catlyn\Model\Element\AbstractElement;

/**
* @method static \Catlyn\Model\DataObject\OnlineShopVoucherToken\Listing getList(array $config = [])
* @method static \Catlyn\Model\DataObject\OnlineShopVoucherToken\Listing|\Catlyn\Model\DataObject\OnlineShopVoucherToken|null getByTokenId(mixed $value, ?int $limit = null, int $offset = 0, ?array $objectTypes = null)
* @method static \Catlyn\Model\DataObject\OnlineShopVoucherToken\Listing|\Catlyn\Model\DataObject\OnlineShopVoucherToken|null getByToken(mixed $value, ?int $limit = null, int $offset = 0, ?array $objectTypes = null)
* @method static \Catlyn\Model\DataObject\OnlineShopVoucherToken\Listing|\Catlyn\Model\DataObject\OnlineShopVoucherToken|null getByVoucherSeries(mixed $value, ?int $limit = null, int $offset = 0, ?array $objectTypes = null)
*/

class OnlineShopVoucherToken extends Concrete
{
protected $classId = "EF_OSVT";
protected $className = "OnlineShopVoucherToken";
protected ?float $tokenId = null;
protected ?string $token = null;
protected \Catlyn\Model\Element\AbstractElement|null|OnlineShopVoucherSeries $voucherSeries;


public static function create(array $values = []): static
{
	$object = new static();
	$object->setValues($values);
	return $object;
}

/**
* Get tokenId - Token ID
* @return float|null
*/
public function getTokenId(): ?float
{
	if ($this instanceof PreGetValueHookInterface && !\Catlyn::inAdmin()) {
		$preValue = $this->preGetValue("tokenId");
		if ($preValue !== null) {
			return $preValue;
		}
	}

	$data = $this->tokenId;

	if ($data instanceof \Catlyn\Model\DataObject\Data\EncryptedField) {
		return $data->getPlain();
	}

	return $data;
}

/**
* Set tokenId - Token ID
* @param float|null $tokenId
* @return $this
*/
public function setTokenId(?float $tokenId): static
{
	/** @var \Catlyn\Model\DataObject\ClassDefinition\Data\Numeric $fd */
	$fd = $this->getClass()->getFieldDefinition("tokenId");
	$this->tokenId = $fd->preSetData($this, $tokenId);
	return $this;
}

/**
* Get token - Token
* @return string|null
*/
public function getToken(): ?string
{
	if ($this instanceof PreGetValueHookInterface && !\Catlyn::inAdmin()) {
		$preValue = $this->preGetValue("token");
		if ($preValue !== null) {
			return $preValue;
		}
	}

	$data = $this->token;

	if ($data instanceof \Catlyn\Model\DataObject\Data\EncryptedField) {
		return $data->getPlain();
	}

	return $data;
}

/**
* Set token - Token
* @param string|null $token
* @return $this
*/
public function setToken(?string $token): static
{
	$this->token = $token;

	return $this;
}

/**
* Get voucherSeries - Voucher Series
* @return OnlineShopVoucherSeries|\Catlyn\Model\Element\AbstractElement|\Catlyn\Model\Element\ElementInterface|null
*/
public function getVoucherSeries(): OnlineShopVoucherSeries|\Catlyn\Model\Element\ElementInterface|\Catlyn\Model\Element\AbstractElement|null
{
	if ($this instanceof PreGetValueHookInterface && !\Catlyn::inAdmin()) {
		$preValue = $this->preGetValue("voucherSeries");
		if ($preValue !== null) {
			return $preValue;
		}
	}

	$data = $this->getClass()->getFieldDefinition("voucherSeries")->preGetData($this);

	if ($data instanceof \Catlyn\Model\DataObject\Data\EncryptedField) {
		return $data->getPlain();
	}

	return $data;
}

/**
* Set voucherSeries - Voucher Series
* @param \Catlyn\Model\DataObject\OnlineShopVoucherSeries|null $voucherSeries
* @return $this
*/
public function setVoucherSeries(?\Catlyn\Model\Element\AbstractElement $voucherSeries): static
{
	/** @var \Catlyn\Model\DataObject\ClassDefinition\Data\ManyToOneRelation $fd */
	$fd = $this->getClass()->getFieldDefinition("voucherSeries");
	$hideUnpublished = \Catlyn\Model\DataObject\Concrete::getHideUnpublished();
	\Catlyn\Model\DataObject\Concrete::setHideUnpublished(false);
	$currentData = $this->getVoucherSeries();
	\Catlyn\Model\DataObject\Concrete::setHideUnpublished($hideUnpublished);
	$isEqual = $fd->isEqual($currentData, $voucherSeries);
	if (!$isEqual) {
		$this->markFieldDirty("voucherSeries", true);
	}
	$this->voucherSeries = $fd->preSetData($this, $voucherSeries);
	return $this;
}

}

