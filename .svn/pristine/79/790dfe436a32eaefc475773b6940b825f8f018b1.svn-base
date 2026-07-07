<?php

class WorkOrderHeader extends WorkOrderHeaderBase {
    const CN_CONSTANT = 'PK';
	const NEW_ORDER = 0;
	const REPROCESS = 1;
	const NEW_ORDER_LITERAL = 'NEW';
	const REPROCESS_LITERAL = 'REPROCESS';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }
    
	public function getProcessingStatus()
	{
		return ($this->is_reprocess) ? self::REPROCESS_LITERAL : self::NEW_ORDER_LITERAL;
	}

    public function getProductionProcessStatus() {

        $heatingFlag = BatchProcessDetail::model()->findByAttributes(array('work_order_header_id' => $this->id));
        $tempering1Flag = ProcessTempering1Detail::model()->findByAttributes(array('work_order_header_id' => $this->id));
        $tempering2Flag = ProcessTempering2Detail::model()->findByAttributes(array('work_order_header_id' => $this->id));
        $tempering3Flag = ProcessTempering3Detail::model()->findByAttributes(array('work_order_header_id' => $this->id));
        $certificateFlag = CertificateHeader::model()->findByAttributes(array('work_order_header_id' => $this->id));

        if ($certificateFlag)
            $progresStatus = 'Certificate';
        elseif ($tempering3Flag)
            $progresStatus = 'Tempering 3';
        elseif ($tempering2Flag)
            $progresStatus = 'Tempering 2';
        elseif ($tempering1Flag)
            $progresStatus = 'Tempering 1';
        elseif ($heatingFlag)
            $progresStatus = 'Heating';
        else
            $progresStatus = 'On Queue';

        return $progresStatus;
    }
    
    public function searchByCertificate() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT work_order_header_id 
                FROM " . CertificateHeader::model()->tableName() . "
            )"
        );
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }

    public function searchByBatchProcess() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT work_order_header_id 
                FROM " . BatchProcessDetail::model()->tableName() . "
            )"
        );
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }
    
    public function searchByProcessTempering1() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT work_order_header_id 
                FROM " . ProcessTempering1Detail::model()->tableName() . "
            ) AND t.id IN (
                SELECT work_order_header_id
                FROM " . BatchProcessDetail::model()->tableName() . "
            )"
        );
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }
    
    public function searchByProcessTempering2() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT work_order_header_id 
                FROM " . ProcessTempering2Detail::model()->tableName() . "
            ) AND t.id IN (
                SELECT work_order_header_id
                FROM " . ProcessTempering1Detail::model()->tableName() . "
            )"
        );
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }
    
    public function searchByProcessTempering3() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT work_order_header_id 
                FROM " . ProcessTempering3Detail::model()->tableName() . "
            ) AND t.id NOT IN (
                SELECT work_order_header_id
                FROM " . CertificateHeader::model()->tableName() . "
            )"
        );
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }
}