<?php

class Receive extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $receiveHeader = ReceiveHeader::model()->find(array(
            'order' => 'id DESC',
        ));

        if ($receiveHeader !== null)
            $this->header->setCodeNumber($receiveHeader->cn_ordinal, $receiveHeader->cn_month, $receiveHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetailByPurchase($id) {
        $sql = "SELECT p.quantity - COALESCE(SUM(r.quantity), 0) AS remaining, p.id AS purchase_order_detail_id
                FROM " . PurchaseOrderDetail::model()->tableName() . " p
                LEFT OUTER JOIN " . ReceiveDetail::model()->tableName() . " r
                ON p.id = r.purchase_order_detail_id
				WHERE p.purchase_order_header_id = :purchase_order_header_id
                GROUP BY p.id
				HAVING remaining > 0
				ORDER BY p.id";

        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, array(':purchase_order_header_id' => $id));

        $this->details = array();

        foreach ($resultSet as $row) {
            $detail = new ReceiveDetail();
            $detail->purchase_order_detail_id = $row['purchase_order_detail_id'];    
//            $detail->quantity = $row['remaining']; 
            $this->details[] = $detail;
        }
//        foreach ($purchaseOrderHeader->purchaseOrderDetails as $purchaseOrderDetail) {
//            $detail = new ReceiveDetail();     
//            $detail->purchase_order_detail_id = $purchaseOrderDetail->id;
//            $this->details[] = $detail;
//        }
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function validate() {
        $valid = $this->header->validate();
        if (!$valid)
            $this->header->addError('error', 'Header Error');

        $valid = $valid && $this->validateDetailsCount();
        $valid = $valid && $this->validateDetailsUnique();

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('quantity', 'purchase_order_detail_id');
                $valid = $valid && $detail->validate($fields);

                if ($detail->quantity > $detail->purchaseOrderDetail->quantity) {
                    $valid = FALSE;
                    $this->header->addError('error', 'Quantity terima lebih besar dari quantity order');
                }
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

    public function validateDetailsUnique() {
        $valid = true;

        $detailsCount = count($this->details);
        for ($i = 0; $i < $detailsCount; $i++) {
            for ($j = $i; $j < $detailsCount; $j++) {
                if ($i === $j)
                    continue;

                if ($this->details[$i]->purchase_order_detail_id === $this->details[$j]->purchase_order_detail_id) {
                    $valid = false;
                    $this->header->addError('error', 'Purchase Detail tidak boleh sama.');
                    break;
                }
            }
        }

        return $valid;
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
        }

        return $valid;
    }

    public function flush() {
        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
            if ($detail->quantity <= 0)
                continue;

            if ($detail->isNewRecord) {
                $detail->receive_header_id = $this->header->id;
                $valid = $valid && $detail->save(false);
            } else {
                if ((int) $detail->is_inactive === 1 && !$this->header->purchaseInvoiceDetails) {
                    $detail->delete();
                    continue;
                }
                else
                    $valid = $valid && $detail->save(false);
            }
        }

        return $valid;
    }

    public function delete($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = true;

            //delete inventory
            $valid = $valid && Inventory::model()->deleteAllByAttributes(array(
                'transaction_ordinal' => $this->header->cn_ordinal,
                'transaction_month' => $this->header->cn_month,
                'transaction_year' => $this->header->cn_year,
                'transaction_type' => 2,
            ));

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

    public function getPurchaseHeaderNumber($receive) {
        $cnOrdinal = $receive->receiveDetails[0]->purchaseOrderDetail->purchaseOrderHeader->cn_ordinal;
        $cnMonth = $receive->receiveDetails[0]->purchaseOrderDetail->purchaseOrderHeader->cn_month;
        $cnYear = $receive->receiveDetails[0]->purchaseOrderDetail->purchaseOrderHeader->cn_year;

        $purchaseOrder = new PurchaseOrderHeader();
        $purchaseOrder->setCodeNumber($cnOrdinal, $cnMonth, $cnYear);
        $purchaseNumber = $purchaseOrder->getCodeNumber(PurchaseHeader::CN_CONSTANT);

        return $purchaseNumber;
    }

    public function getSubTotalQuantity() {
        $total = 0.00;

        foreach ($this->details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->quantity;
        }
        
        return $total;
    }
}
