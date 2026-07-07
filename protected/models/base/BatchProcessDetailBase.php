<?php

/**
 * @property integer $id
 * @property string $weight
 * @property integer $batch_process_header_id
 * @property integer $work_order_header_id
 * @property integer $material_id
 * @property integer $process_type_id
 * @property integer $is_inactive
 *
 * @property ProcessType $processType
 * @property BatchProcessHeader $batchProcessHeader
 * @property WorkOrderHeader $workOrderHeader
 * @property Material $material
 */
class BatchProcessDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_batch_process_detail';
	}

	public function rules()
	{
		return array(
			array('batch_process_header_id, work_order_header_id, material_id, process_type_id', 'required'),
			array('batch_process_header_id, work_order_header_id, material_id, process_type_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, weight, batch_process_header_id, work_order_header_id, material_id, process_type_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'processType' => array(self::BELONGS_TO, 'ProcessType', 'process_type_id'),
			'batchProcessHeader' => array(self::BELONGS_TO, 'BatchProcessHeader', 'batch_process_header_id'),
			'workOrderHeader' => array(self::BELONGS_TO, 'WorkOrderHeader', 'work_order_header_id'),
			'material' => array(self::BELONGS_TO, 'Material', 'material_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'weight' => 'Weight',
			'batch_process_header_id' => 'Batch Process Header',
			'work_order_header_id' => 'Work Order Header',
			'material_id' => 'Material',
			'process_type_id' => 'Process Type',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.batch_process_header_id', $this->batch_process_header_id);
		$criteria->compare('t.work_order_header_id', $this->work_order_header_id);
		$criteria->compare('t.material_id', $this->material_id);
		$criteria->compare('t.process_type_id', $this->process_type_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
