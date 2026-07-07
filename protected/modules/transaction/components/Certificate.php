<?php

class Certificate extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $certificateHeader = CertificateHeader::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
                ));

        if ($certificateHeader !== null)
            $this->header->setCodeNumber($certificateHeader->cn_ordinal, $certificateHeader->cn_month, $certificateHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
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

            $valid = $valid && $this->header->delete();

            foreach ($this->details as $detail)
                $valid = $valid && $detail->delete();      //insert one detail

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

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('hardness');
                $valid = $detail->validate($fields) && $valid;     //validate each row using Yii's validate() method
            }
        }

        return $valid;
    }

    public function flush() {
        $valid = $this->header->save(false);


        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                if (empty($detail->hardness))
                    continue;

                if ($detail->isNewRecord)
                    $detail->certificate_header_id = $this->header->id;

                $valid = $detail->save(FALSE) && $valid;       //insert one detail
            }
        }

        return $valid;
    }

    public function setProcessHeating() {
        $batchProcessDetail = BatchProcessDetail::model()->findByAttributes(array('work_order_header_id' => $this->header->work_order_header_id));
        $processHeating = ProcessHeating::model()->findByAttributes(array('batch_process_header_id' => $batchProcessDetail->batch_process_header_id));
            
        $this->header->preheat_1_temperature = ($processHeating === null) ? 0.00 : $processHeating->preheat_1_temperature;
        $this->header->preheat_1_time = ($processHeating === null) ? 0.00 : $processHeating->preheat_1_holding_time;
        $this->header->preheat_2_temperature = ($processHeating === null) ? 0.00 : $processHeating->preheat_2_temperature;
        $this->header->preheat_2_time = ($processHeating === null) ? 0.00 : $processHeating->preheat_2_holding_time;
        $this->header->austenite_temperature = ($processHeating === null) ? 0.00 : $processHeating->austenitizing_temperature;
        $this->header->austenite_time = ($processHeating === null) ? 0.00 : $processHeating->austenitizing_holding_time;
    }
    
    public function setProcessTempering1() {
        $processTempering1Detail = ProcessTempering1Detail::model()->findByAttributes(array('work_order_header_id' => $this->header->work_order_header_id));
            
        $this->header->tempering_1_temperature = ($processTempering1Detail === null) ? 0.00 : $processTempering1Detail->processTempering1Header->temperature;
        $this->header->tempering_1_time = ($processTempering1Detail === null) ? 0.00 : $processTempering1Detail->processTempering1Header->holding_time;
    }
    
    public function setProcessTempering2() {
        $processTempering2Detail = ProcessTempering2Detail::model()->findByAttributes(array('work_order_header_id' => $this->header->work_order_header_id));
            
        $this->header->tempering_2_temperature = ($processTempering2Detail === null) ? 0.00 : $processTempering2Detail->processTempering2Header->temperature;
        $this->header->tempering_2_time = ($processTempering2Detail === null) ? 0.00 : $processTempering2Detail->processTempering2Header->holding_time;
    }
    
//    public function setProcessTempering3() {
//        $customerMaterialSaleProcess = CustomerPricingType::model()->findByPk($this->header->customer_pricing_type_id_1);
//            
//        $this->header->unit_price_1 = ($customerMaterialSaleProcess === null) ? 0.00 : $customerMaterialSaleProcess->selling_price;
//    }
    
}
