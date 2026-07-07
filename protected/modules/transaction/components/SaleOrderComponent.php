<?php

class SaleOrderComponent extends CComponent {

    public $header;
    public $details;
    public $orderReceiveDetailIsProcessedList;

    public function __construct($header, array $details, array $orderReceiveDetailIsProcessedList) {
        $this->header = $header;
        $this->details = $details;
        $this->orderReceiveDetailIsProcessedList = $orderReceiveDetailIsProcessedList;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $saleOrder = SaleOrder::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
                ));

        if ($saleOrder !== null)
            $this->header->setCodeNumber($saleOrder->cn_ordinal, $saleOrder->cn_month, $saleOrder->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetailByOrderReceive($id) {
        $sql = "SELECT od.id, od.order_receive_header_id
                FROM " . OrderReceiveDetail::model()->tableName() . " od
                WHERE od.order_receive_header_id = :order_receive_header_id AND od.is_inactive = 0 AND od.id NOT IN (
                    SELECT order_receive_detail_id 
                    FROM " . SaleOrderReceive::model()->tableName() . "
                )";

        $resultSet = CActiveRecord::$db->createCommand($sql)->queryAll(true, array(':order_receive_header_id' => $id));
        $this->details = array();

        foreach ($resultSet as $row) {
            $detail = new SaleOrderReceive();
            $detail->order_receive_detail_id = $row['id'];
            $this->details[] = $detail;
        }
    }

    public function removeDetail($index) {
        array_splice($this->details, $index, 1);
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
            
            foreach ($this->details as $detail)
                $valid = $valid && $detail->delete();      //insert one detail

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

        $valid = $this->validateDetailsCount() && $valid;

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('quantity', 'measurement');
                $valid = $detail->validate($fields) && $valid;     //validate each row using Yii's validate() method
            }
        }
        else
            $valid = FALSE;

        return $valid;
    }

    public function validateDetailsCount() {          //validate if detail has at least one row
        $valid = true;
        if (count($this->details) === 0) {
            $valid = false;
            $this->header->addError('error', 'No Details Found. At least one record is required.');
        }

        return $valid;
    }

    public function flush() {
//        $isReceiveUpdate = $this->header->isNewRecord;
        
        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
//            if ($detail->quantity <= 0)
//                continue;

            if ($detail->isNewRecord)
                $detail->sale_order_id = $this->header->id;

            $valid = $detail->save(FALSE) && $valid;       //insert one detail
        }
        
//        if ($isReceiveUpdate) {
//            foreach ($this->orderReceiveDetailIsProcessedList as $id => $isProcessed) {
//                $orderReceiveDetail = OrderReceiveDetail::model()->findByPk($id);
//                $orderReceiveDetail->is_processed = 1;
//                $orderReceiveDetail->save(false);
//            }
//        }

        return $valid;
    }

    public function getTotalQuantity() {
        $total = 0; 
        
        foreach ($this->details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->orderReceiveDetail->quantity;
        }
        
        return $total;
    }
    
    public function getTotalWeight() {
        $total = 0.00; 
        
        foreach ($this->details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->orderReceiveDetail->weight;
        }
        
        return $total;
        
    }
}
