<?php

class TransactionOrderComponent extends CComponent {

    public $header;

    public function __construct($header) {
        $this->header = $header;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $transactionOrder = TransactionOrder::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
                ));

        if ($transactionOrder !== null)
            $this->header->setCodeNumber($transactionOrder->cn_ordinal, $transactionOrder->cn_month, $transactionOrder->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

   
    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate() && $this->flush();

            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
            $this->header->addError('error', $e->getMessage());
        }

        return $valid;
    }

    public function delete($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = true;

            $valid = $valid && $this->header->delete();

            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
        }

        return $valid;
    }

    public function validate() {
        $valid = $this->header->validate();
        if (!$valid)
            $this->header->addError('error', 'Header Error');

        return $valid;
    }

    public function flush() {
        $valid = $this->header->save(false);

        return $valid;
    }

    public function setUnitPrice1() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_1);
            
        $this->header->unit_price_1 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->selling_price;
    }
    
    public function setDiscount1() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_1);
            
        $this->header->discount_1 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->discount;
    }
    
    public function getTotal1() {
        $customerPricingType = $this->header->customerPricingTypeId1;
        if ($customerPricingType === null) {
            return 0.00;
        }
        return ((int)$customerPricingType->pricingType->is_by_weight === 1) ? $this->header->unit_price_1 * $this->header->saleOrder->weight_1 * (1 - $this->header->discount_1 / 100) : $this->header->unit_price_1 * $this->header->saleOrder->quantity_1 * (1 - $this->header->discount_1 / 100);
    }
    
    public function setUnitPrice2() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_2);
            
        $this->header->unit_price_2 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->selling_price;
    }
    
    public function setDiscount2() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_2);
            
        $this->header->discount_2 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->discount;
    }
    
    public function getTotal2() {
        $customerPricingType = $this->header->customerPricingTypeId2;
        if ($customerPricingType === null) {
            return 0.00;
        }
        return ((int)$customerPricingType->pricingType->is_by_weight === 1) ? $this->header->unit_price_2 * $this->header->saleOrder->weight_2 * (1 - $this->header->discount_2 / 100) : $this->header->unit_price_2 * $this->header->saleOrder->quantity_2 * (1 - $this->header->discount_2 / 100);
    }
    
    public function setUnitPrice3() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_3);
            
        $this->header->unit_price_3 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->selling_price;
    }
    
    public function setDiscount3() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_3);
            
        $this->header->discount_3 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->discount;
    }
    
    public function getTotal3() {
        $customerPricingType = $this->header->customerPricingTypeId3;
        if ($customerPricingType === null) {
            return 0.00;
        }
        return ((int)$customerPricingType->pricingType->is_by_weight === 1) ? $this->header->unit_price_3 * $this->header->saleOrder->weight_3 * (1 - $this->header->discount_3 / 100) : $this->header->unit_price_3 * $this->header->saleOrder->quantity_3 * (1 - $this->header->discount_3 / 100);
    }
    
    public function setUnitPrice4() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_4);
            
        $this->header->unit_price_4 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->selling_price;
    }
    
    public function setDiscount4() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_4);
            
        $this->header->discount_4 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->discount;
    }
    
    public function getTotal4() {
        $customerPricingType = $this->header->customerPricingTypeId4;
        if ($customerPricingType === null) {
            return 0.00;
        }
        return ((int)$customerPricingType->pricingType->is_by_weight === 1) ? $this->header->unit_price_4 * $this->header->saleOrder->weight_4 * (1 - $this->header->discount_4 / 100) : $this->header->unit_price_4 * $this->header->saleOrder->quantity_4 * (1 - $this->header->discount_4 / 100);
    }
    
    public function setUnitPrice5() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_5);
            
        $this->header->unit_price_5 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->selling_price;
    }
    
    public function setDiscount5() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_5);
            
        $this->header->discount_5 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->discount;
    }
    
    public function getTotal5() {
        $customerPricingType = $this->header->customerPricingTypeId5;
        if ($customerPricingType === null) {
            return 0.00;
        }
        return ((int)$customerPricingType->pricingType->is_by_weight === 1) ? $this->header->unit_price_5 * $this->header->saleOrder->weight_5 * (1 - $this->header->discount_5 / 100) : $this->header->unit_price_5 * $this->header->saleOrder->quantity_5 * (1 - $this->header->discount_5 / 100);
    }
    
    public function setUnitPrice6() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_6);
            
        $this->header->unit_price_6 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->selling_price;
    }
    
    public function setDiscount6() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_6);
            
        $this->header->discount_6 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->discount;
    }
    
    public function getTotal6() {
        $customerPricingType = $this->header->customerPricingTypeId6;
        if ($customerPricingType === null) {
            return 0.00;
        }
        return ((int)$customerPricingType->pricingType->is_by_weight === 1) ? $this->header->unit_price_6 * $this->header->saleOrder->weight_6 * (1 - $this->header->discount_6 / 100) : $this->header->unit_price_6 * $this->header->saleOrder->quantity_6 * (1 - $this->header->discount_6 / 100);
    }
    
    public function setUnitPrice7() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_7);
            
        $this->header->unit_price_7 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->selling_price;
    }
    
    public function setDiscount7() {
        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_7);
            
        $this->header->discount_7 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->discount;
    }
    
    public function getTotal7() {
        $customerPricingType = $this->header->customerPricingTypeId7;
        if ($customerPricingType === null) {
            return 0.00;
        }
        return ((int)$customerPricingType->pricingType->is_by_weight === 1) ? $this->header->unit_price_7 * $this->header->saleOrder->weight_7 * (1 - $this->header->discount_7 / 100) : $this->header->unit_price_7 * $this->header->saleOrder->quantity_7 * (1 - $this->header->discount_7 / 100);
    }
    
    public function getSubTotal() {
        return $this->total1 + $this->total2 + $this->total3 + $this->total4 + $this->total5 + $this->total6 + $this->total7;
    }
    
    public function getTaxValue() {
        return ((int)$this->header->is_tax === 1) ? $this->subTotal * 0.1 : 0.00;
    }
    
    public function getGrandTotal() {
        return $this->subTotal + $this->taxValue;
    }
}
