<?php

class SaleOrder extends SaleOrderBase {
    const CN_CONSTANT = 'KTI';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function searchByWorkOrder() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT sale_order_id 
                FROM " . WorkOrderHeader::model()->tableName() . "
            )"
        );
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }
    
    public function getTotalQuantity() {
        $total = 0; 
        
        foreach ($this->saleOrderReceives as $saleOrderReceive) {
            if ($saleOrderReceive->is_inactive == 0)
                $total += $saleOrderReceive->orderReceiveDetail->quantity;
        }
        
        return $total;
    }
    
    public function getTotalWeight() {
        $total = 0.00; 
        
        foreach ($this->saleOrderReceives as $saleOrderReceive) {
            if ($saleOrderReceive->is_inactive == 0)
                $total += $saleOrderReceive->orderReceiveDetail->weight;
        }
        
        return $total;
        
    }
    
    public function getMaterialHardness() {
        return $this->saleOrderReceives[0]->orderReceiveDetail->material_hardness;
    }
//    public function getTotalQuantity() {
//        return $this->quantity_1 + $this->quantity_2 + $this->quantity_3 + $this->quantity_4 + $this->quantity_5 + $this->quantity_6 + $this->quantity_7;
//    }
//    
//    public function getTotalWeight() {
//        return $this->weight_1 + $this->weight_2 + $this->weight_3 + $this->weight_4 + $this->weight_5 + $this->weight_6 + $this->weight_7;
//    }
}