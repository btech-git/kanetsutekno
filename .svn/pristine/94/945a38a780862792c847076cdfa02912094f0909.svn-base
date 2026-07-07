<?php

class ReceiveDetail extends ReceiveDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getPurchaseOrderQuantityRemaining() {
        $sql = "SELECT p.quantity - COALESCE(SUM(r.quantity), 0) AS quantity_remaining, 
                p.id AS purchase_order_detail_id
				FROM " . PurchaseOrderDetail::model()->tableName() . " p
				LEFT OUTER JOIN " . ReceiveDetail::model()->tableName() . " r
				ON p.id = r.purchase_order_detail_id
				WHERE p.id = :purchase_order_detail_id
                GROUP BY purchase_order_detail_id";

        $value = Yii::app()->db->createCommand($sql)->queryScalar(array(
            ':purchase_order_detail_id' => $this->purchase_order_detail_id,
        ));

        return ($value === false) ? 0 : $value;
    }

}