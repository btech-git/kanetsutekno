<?php

class SaleInvoiceDetail extends SaleInvoiceDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}

    public function getUnitPriceAfterDiscount() {
        return $this->unit_price * (1 - $this->discount / 100);
    }

    public function getTotal() {
        if ($this->customerPricingType !== null)
            return (((int)$this->customerPricingType->pricingType->is_by_weight === 1) ? $this->weight : $this->quantity) * $this->unitPriceAfterDiscount;
        else 
            return 0.00;
    }

    public function getTotalBeforeDiscount() {
        return $this->quantity * $this->unit_price;
    }

    public function getPpn() {
        if ($this->saleInvoiceHeader->is_tax)
            return $this->getTotal() * 10 / 100;
        else
            return 0;
    }        
}