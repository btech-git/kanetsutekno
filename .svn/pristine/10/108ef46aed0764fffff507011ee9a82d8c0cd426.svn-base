<?php

/**
 * @property integer $id
 * @property string $weight
 * @property integer $process_tempering_2_header_id
 * @property integer $work_order_header_id
 * @property integer $is_inactive
 *
 * @property ProcessTempering2Header $processTempering2Header
 * @property WorkOrderHeader $workOrderHeader
 */
class ProcessTempering2DetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_process_tempering_2_detail';
	}

	public function rules()
	{
		return array(
			array('process_tempering_2_header_id, work_order_header_id', 'required'),
			array('process_tempering_2_header_id, work_order_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, weight, process_tempering_2_header_id, work_order_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'processTempering2Header' => array(self::BELONGS_TO, 'ProcessTempering2Header', 'process_tempering_2_header_id'),
			'workOrderHeader' => array(self::BELONGS_TO, 'WorkOrderHeader', 'work_order_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'weight' => 'Weight',
			'process_tempering_2_header_id' => 'Process Tempering 2 Header',
			'work_order_header_id' => 'Work Order Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.process_tempering_2_header_id', $this->process_tempering_2_header_id);
		$criteria->compare('t.work_order_header_id', $this->work_order_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
