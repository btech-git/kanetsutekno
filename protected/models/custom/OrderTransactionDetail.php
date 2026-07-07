<?php

class OrderTransactionDetail extends OrderTransactionDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getUnitPrice() {
        $customerPricingType = CustomerPricingType::model()->findByPk($this->customer_pricing_type_id);
            
        return ($customerPricingType === null) ? 0.00 : $customerPricingType->selling_price;
    }
    
    public function getDiscountMaster() {
        $customerPricingType = CustomerPricingType::model()->findByPk($this->customer_pricing_type_id);
            
        return ($customerPricingType === null) ? 0.00 : $customerPricingType->discount;
    }

    public function getTotal() {
        if ($this->customerPricingType !== null)
            return (((int)$this->customerPricingType->pricingType->is_by_weight === 1) ? $this->weight : $this->quantity) * $this->unit_price * (1 - $this->discount / 100);
        else 
            return 0.00;
    }
    
    public function getTotalWithTax() {
        return ((int)$this->orderTransactionHeader->is_tax === 1) ? $this->getTotal() * 1.1 : $this->getTotal();
    }
}