<?php
declare(strict_types=1);

namespace Catlyn\Model\DataObject\OnlineShopOrder;

use Catlyn\Model\DataObject\Exception\InheritanceParentNotFoundException;

class PaymentProvider extends \Catlyn\Model\DataObject\Objectbrick {

protected $brickGetters = ['PaymentProviderUnzer'];


protected ?\Catlyn\Model\DataObject\Objectbrick\Data\PaymentProviderUnzer $PaymentProviderUnzer = null;

    public function getPaymentProviderUnzer(): ?\Catlyn\Model\DataObject\Objectbrick\Data\PaymentProviderUnzer
{
	return $this->PaymentProviderUnzer;
}

    public function setPaymentProviderUnzer(\Catlyn\Model\DataObject\Objectbrick\Data\PaymentProviderUnzer $PaymentProviderUnzer): static
{
	$this->PaymentProviderUnzer = $PaymentProviderUnzer;
	return $this;
}

}

