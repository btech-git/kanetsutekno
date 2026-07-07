<?php

class Delivery extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $deliveryHeader = DeliveryHeader::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
        ));

        if ($deliveryHeader !== null)
            $this->header->setCodeNumber($deliveryHeader->cn_ordinal, $deliveryHeader->cn_month, $deliveryHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetailByOrderTransaction($id) {
        $sql = "SELECT o.quantity - COALESCE(d.quantity, 0) AS remaining, o.id AS order_transaction_detail_id, o.weight AS weight
                FROM " . OrderTransactionDetail::model()->tableName() . " o
                LEFT OUTER JOIN
                (
                    SELECT order_transaction_detail_id, SUM(quantity) AS quantity
                    FROM " . DeliveryDetail::model()->tableName() . "
                    GROUP BY order_transaction_detail_id
                ) d
                ON o.id = d.order_transaction_detail_id
				WHERE o.order_transaction_header_id = :order_transaction_header_id
				HAVING remaining > 0
				ORDER BY o.id";

        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, array(':order_transaction_header_id' => $id));

        $this->details = array();

        foreach ($resultSet as $row) {
            $detail = new DeliveryDetail();
            $detail->order_transaction_detail_id = $row['order_transaction_detail_id'];    
            $detail->weight = $row['weight']; 
            $detail->quantity = $row['remaining']; 
            $this->details[] = $detail;
        }
    }

//    public function addDetail($id) {
//        $certificateHeader = CertificateHeader::model()->findByPk($id);
//
//        $exist = false;
//        foreach ($this->details as $i => $detail) {
//            if ($certificateHeader->id === $detail->certificate_header_id) {
//                $exist = true;
//                break;
//            }
//        }
//
//        if (!$exist) {
//            $deliveryDetail = new DeliveryDetail();
//            $deliveryDetail->certificate_header_id = $id;
//            $this->details[] = $deliveryDetail;
//        }
//    }

    public function removeDetailAt($index) {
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
                $valid = $valid && $detail->delete();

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
        else {
            $valid = $valid && $this->validateDetailsCount();
            if (!$valid)
                $this->header->addError('error', 'Validate Details Error');
//            else {
//                $valid = $valid && $this->validateDetailsUnique();
//                if (!$valid)
//                    $this->header->addError('error', 'Validate Unique Error');
//            }
        }
        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('weight, quantity, certificate_header_id');
                $valid = $valid && $detail->validate($fields);
            }
        }
        else
            $valid = false;
        return $valid;
    }

    public function validateDetailsCount() {
        $valid = true;
        if (count($this->details) === 0) {
            $valid = false;
            $this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
        }

        return $valid;
    }

    public function flush() {
        $valid = $this->header->save(false);
        
        foreach ($this->details as $detail) {
            if ($detail->quantity <= 0)
                continue;
            
            if ($detail->isNewRecord) {
                $detail->delivery_header_id = $this->header->id;
                $valid = $valid && $detail->save(false);
            }
        }

        return $valid;
    }
//    public function validateDetailsUnique() {
//        $valid = true;
//
//        $detailsCount = count($this->details);
//        for ($i = 0; $i < $detailsCount; $i++) {
//            for ($j = $i; $j < $detailsCount; $j++) {
//                if ($i === $j)
//                    continue;
//
//                if ($this->details[$i]->certificate_header_id === $this->details[$j]->certificate_header_id) {
//                    $valid = false;
//                    $this->header->addError('error', 'Certificate tidak boleh sama.');
//                    break;
//                }
//            }
//        }
//
//        return $valid;
//    }

}
