<?php

class OrderReceiveHeader extends OrderReceiveHeaderBase
{
    const CN_CONSTANT = 'KTI';
         
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getTotalQuantity() {
        $totalQuantity = 0;
        
        foreach ($this->orderReceiveDetails as $detail) {
            $totalQuantity += $detail->quantity;
        }
        
        return $totalQuantity;
    }
    
    public function getTotalWeight() {
        $totalWeight = 0.00;
        
        foreach ($this->orderReceiveDetails as $detail) {
            $totalWeight += $detail->weight;
        }
        
        return $totalWeight;
    }
    
    public function searchBySaleOrder() {
        $criteria = new CDbCriteria;

        $criteria->condition = "EXISTS (
			SELECT COUNT(r.id) - COUNT(s.id) AS remaining
            FROM " . OrderReceiveDetail::model()->tableName() . " r
            LEFT OUTER JOIN "  . SaleOrderReceive::model()->tableName() . " s ON r.id = s.order_receive_detail_id
			WHERE t.id = r.order_receive_header_id AND r.is_processed = 0
			GROUP BY r.id
			HAVING remaining > 0
		)";

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.customer_delivery_number', $this->customer_delivery_number, true);
		$criteria->compare('t.reference', $this->reference, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.customer_id', $this->customer_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
    
    public function searchByOrderTransaction() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT order_receive_header_id 
                FROM " . OrderTransactionHeader::model()->tableName() . "
            )"
        );
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }
}