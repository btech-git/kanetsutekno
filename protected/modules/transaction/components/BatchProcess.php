<?php

class BatchProcess extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $batchProcessHeader = BatchProcessHeader::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
        ));

        if ($batchProcessHeader !== null)
            $this->header->setCodeNumber($batchProcessHeader->cn_ordinal, $batchProcessHeader->cn_month, $batchProcessHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($id) {
        $workOrderHeader = WorkOrderHeader::model()->findByPk($id);

        $exist = false;
        foreach ($this->details as $i => $detail) {
            if ($workOrderHeader->id === $detail->work_order_header_id) {
                $exist = true;
                break;
            }
        }

        if (!$exist) {
            $batchProcessDetail = new BatchProcessDetail();
            $batchProcessDetail->work_order_header_id = $id;
            $batchProcessDetail->material_id = $workOrderHeader->saleOrder->materialEquivalent->material_id;
            $batchProcessDetail->weight = $workOrderHeader->saleOrder->totalWeight;
            $batchProcessDetail->process_type_id = $workOrderHeader->saleOrder->process_type_id;
            $this->details[] = $batchProcessDetail;
        }
    }

    public function resetDetail()
    {
        $this->details = array();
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

//    public function delete($dbConnection) {
//        $dbTransaction = $dbConnection->beginTransaction();
//        try {
//            $valid = true;
//
//            $valid = $valid && $this->header->delete();
//
//            if ($valid)
//                $dbTransaction->commit();
//            else
//                $dbTransaction->rollback();
//        } catch (Exception $e) {
//            $dbTransaction->rollback();
//            $valid = false;
//        }
//
//        return $valid;
//    }

    public function validate() {
        $valid = $this->header->validate();
        $valid = $this->validateDetailsCount() && $valid;


        if ($valid) {
            foreach ($this->details as $detail) {
                $fields = array('weight', 'work_order_header_id');
                $valid = $detail->validate($fields) && $valid;
            }
        }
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
        $this->header->weight = $this->totalWeight;
        $valid = $this->header->save(false);
        
        foreach ($this->details as $detail) {

            if ($detail->isNewRecord) 
                $detail->batch_process_header_id = $this->header->id;

            $valid = $detail->save(false) && $valid;
        }
        return $valid;
    }

    //Function Hitungan
    public function getTotalWeight() {
        $total = 0.00;
        
        foreach ($this->details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->weight;
        }

        return $total;
    }
}
