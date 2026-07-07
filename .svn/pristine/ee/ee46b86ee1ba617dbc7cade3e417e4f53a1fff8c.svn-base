<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $temperature
 * @property string $holding_time
 * @property string $start_time
 * @property string $finish_time
 * @property string $date_processing
 * @property string $note
 * @property integer $employee_id
 * @property integer $machine_id
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property ProcessTempering3Detail[] $processTempering3Details
 * @property Employee $employee
 * @property Machine $machine
 * @property Admin $admin
 */
class ProcessTempering3HeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkn_process_tempering_3_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, temperature, holding_time, start_time, finish_time, date_processing, employee_id, machine_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, employee_id, machine_id, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('temperature, holding_time, start_time, finish_time', 'length', 'max'=>60),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, temperature, holding_time, start_time, finish_time, date_processing, note, employee_id, machine_id, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'processTempering3Details' => array(self::HAS_MANY, 'ProcessTempering3Detail', 'process_tempering_3_header_id'),
			'employee' => array(self::BELONGS_TO, 'Employee', 'employee_id'),
			'machine' => array(self::BELONGS_TO, 'Machine', 'machine_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date' => 'Date',
			'temperature' => 'Temperature',
			'holding_time' => 'Holding Time',
			'start_time' => 'Start Time',
			'finish_time' => 'Finish Time',
			'date_processing' => 'Date Processing',
			'note' => 'Note',
			'employee_id' => 'Employee',
			'machine_id' => 'Machine',
			'admin_id' => 'Admin',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.temperature', $this->temperature, true);
		$criteria->compare('t.holding_time', $this->holding_time, true);
		$criteria->compare('t.start_time', $this->start_time, true);
		$criteria->compare('t.finish_time', $this->finish_time, true);
		$criteria->compare('t.date_processing', $this->date_processing, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.employee_id', $this->employee_id);
		$criteria->compare('t.machine_id', $this->machine_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
