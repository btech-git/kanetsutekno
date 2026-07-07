<?php

class BatchProcessHeader extends BatchProcessHeaderBase
{
    const CN_CONSTANT = 'BP';
    
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
	public function getTotalWeightByProcessType($processTypeId)
	{
		$totalQuantity = 0.00;
		
		foreach ($this->batchProcessDetails(array(
			'condition' => 'process_type_id = :process_type_id AND is_inactive = 0', 
			'params' => array(
                ':process_type_id' => $processTypeId
            ))) as $batchProcessDetail
        ) {
			$totalQuantity += $batchProcessDetail->weight;
		}
		
		return $totalQuantity;
	}
	
	public function getTotalWeightByMaterial($materialId)
	{
		$totalQuantity = 0.00;
		
		foreach ($this->batchProcessDetails(array(
			'condition' => 'material_id = :material_id AND is_inactive = 0', 
			'params' => array(
                ':material_id' => $materialId
            ))) as $batchProcessDetail
        ) {
			$totalQuantity += $batchProcessDetail->weight;
		}
		
		return $totalQuantity;
	}
	
    public function searchByProcessHeating() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT batch_process_header_id 
                FROM " . ProcessHeating::model()->tableName() . "
            )"
        );
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }
    
}