<?php

class TransactionOrder extends TransactionOrderBase {
    const CN_CONSTANT = 'SO';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getTotal1() {
        if ($this->customerPricingTypeId1 !== null)
            return ((int)$this->customerPricingTypeId1->pricingType->is_by_weight === 1) ? $this->unit_price_1 * $this->saleOrder->weight_1 * (1 - $this->discount_1 / 100) : $this->unit_price_1 * $this->saleOrder->quantity_1 * (1 - $this->discount_1 / 100);
        else 
            return 0;
    }
    
    public function getTotal2() {
        if ($this->customerPricingTypeId2 !== null)
            return ((int)$this->customerPricingTypeId2->pricingType->is_by_weight === 1) ? $this->unit_price_2 * $this->saleOrder->weight_2 * (1 - $this->discount_2 / 100) : $this->unit_price_2 * $this->saleOrder->quantity_2 * (1 - $this->discount_2 / 100);
        else 
            return 0;
    }
    
    public function getTotal3() {
        if ($this->customerPricingTypeId3 !== null)
            return ((int)$this->customerPricingTypeId3->pricingType->is_by_weight === 1) ? $this->unit_price_3 * $this->saleOrder->weight_3 * (1 - $this->discount_3 / 100) : $this->unit_price_3 * $this->saleOrder->quantity_3 * (1 - $this->discount_3 / 100);
        else 
            return 0;
    }
    
    public function getTotal4() {
        if ($this->customerPricingTypeId4 !== null)
            return ((int)$this->customerPricingTypeId4->pricingType->is_by_weight === 1) ? $this->unit_price_4 * $this->saleOrder->weight_4 * (1 - $this->discount_4 / 100) : $this->unit_price_4 * $this->saleOrder->quantity_4 * (1 - $this->discount_4 / 100);
        else 
            return 0;
    }
    
    public function getTotal5() {
        if ($this->customerPricingTypeId5 !== null)
            return ((int)$this->customerPricingTypeId5->pricingType->is_by_weight === 1) ? $this->unit_price_5 * $this->saleOrder->weight_5 * (1 - $this->discount_5 / 100) : $this->unit_price_5 * $this->saleOrder->quantity_5 * (1 - $this->discount_5 / 100);
        else 
            return 0;
    }
    
    public function getTotal6() {
        if ($this->customerPricingTypeId6 !== null)
            return ((int)$this->customerPricingTypeId6->pricingType->is_by_weight === 1) ? $this->unit_price_6 * $this->saleOrder->weight_6 * (1 - $this->discount_6 / 100) : $this->unit_price_6 * $this->saleOrder->quantity_6 * (1 - $this->discount_6 / 100);
        else 
            return 0;
    }
    
    public function getTotal7() {
        if ($this->customerPricingTypeId7 !== null)
            return ((int)$this->customerPricingTypeId7->pricingType->is_by_weight === 1) ? $this->unit_price_7 * $this->saleOrder->weight_7 * (1 - $this->discount_7 / 100) : $this->unit_price_7 * $this->saleOrder->quantity_7 * (1 - $this->discount_7 / 100);
        else 
            return 0;
    }
    
    public function getSubTotal() {
        return $this->total1 + $this->total2 + $this->total3 + $this->total4 + $this->total5 + $this->total6 + $this->total7;
    }
    
    public function getDiscountAmount() {
        return $this->subTotal * $this->discount_global / 100;
    }
    
    public function getTaxValue() {
        return ((int)$this->is_tax === 1) ? ($this->subTotal - $this->discountAmount) * 0.1 : 0.00;
    }
    
    public function getGrandTotal() {
        return $this->subTotal - $this->discountAmount + $this->taxValue;
    }
    
    public function searchByDelivery() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT transaction_order_id 
                FROM " . DeliveryHeader::model()->tableName() . "
            )"
        );
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }
}