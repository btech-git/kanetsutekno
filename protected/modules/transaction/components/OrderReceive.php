<?php
class OrderReceive extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $orderReceiveHeader = OrderReceiveHeader::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
        ));

        if ($orderReceiveHeader !== null)
            $this->header->setCodeNumber($orderReceiveHeader->cn_ordinal, $orderReceiveHeader->cn_month, $orderReceiveHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail() {
        $detail = new OrderReceiveDetail();

        $this->details[] = $detail;
    }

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
        }
        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('quantity', 'weight', 'item_name', 'dimension', 'material_hardness');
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
                $detail->order_receive_header_id = $this->header->id;
                $valid = $valid && $detail->save(false);
            }  else {
                $valid = $valid && $detail->save(false);
            }
        }

        return $valid;
    }
    
    public function getTotalQuantity() {
        $totalQuantity = 0;
        
        foreach ($this->details as $detail) {
            $totalQuantity += $detail->quantity;
        }
        
        return $totalQuantity;
    }
    
    public function getTotalWeight() {
        $totalWeight = 0.00;
        
        foreach ($this->details as $detail) {
            $totalWeight += $detail->weight;
        }
        
        return $totalWeight;
    }
}
