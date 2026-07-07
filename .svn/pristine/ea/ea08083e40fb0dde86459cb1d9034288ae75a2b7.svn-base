<?php

class DeliveryHeader extends DeliveryHeaderBase
{
    const CN_CONSTANT = 'SJ';
    
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getTotalQuantity() {
        $total = 0;
        
        foreach ($this->deliveryDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->quantity;
        }

        return $total;        
    }
    
    public function getTotalWeight() {
        $total = 0;
        
        foreach ($this->deliveryDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->weight;
        }

        return $total;        
    }
    
    public function searchBySaleInvoice() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT delivery_header_id 
                FROM " . SaleInvoiceHeader::model()->tableName() . "
            )"
        );
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }
}