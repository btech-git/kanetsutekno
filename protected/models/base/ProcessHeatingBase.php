<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $preheat_1_temperature
 * @property string $preheat_1_holding_time
 * @property string $preheat_1_start_time
 * @property string $preheat_1_finish_time
 * @property string $preheat_1_date
 * @property string $preheat_2_temperature
 * @property string $preheat_2_holding_time
 * @property string $preheat_2_start_time
 * @property string $preheat_2_finish_time
 * @property string $preheat_2_date
 * @property string $austenitizing_temperature
 * @property string $austenitizing_holding_time
 * @property string $austenitizing_start_time
 * @property string $austenitizing_finish_time
 * @property string $austenitizing_date
 * @property string $note
 * @property integer $preheat_1_machine_id
 * @property integer $preheat_2_machine_id
 * @property integer $austenitizing_machine_id
 * @property integer $preheat_1_employee_id
 * @property integer $preheat_2_employee_id
 * @property integer $austenitizing_employee_id
 * @property integer $batch_process_header_id
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property Machine $preheat1Machine
 * @property Machine $preheat2Machine
 * @property Machine $austenitizingMachine
 * @property Employee $preheat1Employee
 * @property Employee $preheat2Employee
 * @property Employee $austenitizingEmployee
 * @property BatchProcessHeader $batchProcessHeader
 * @property Admin $admin
 */
class ProcessHeatingBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkn_process_heating';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, preheat_1_temperature, preheat_1_holding_time, preheat_1_start_time, preheat_1_finish_time, preheat_1_date, austenitizing_temperature, austenitizing_holding_time, austenitizing_start_time, austenitizing_finish_time, austenitizing_date, preheat_1_machine_id, austenitizing_machine_id, preheat_1_employee_id, austenitizing_employee_id, batch_process_header_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, preheat_1_machine_id, preheat_2_machine_id, austenitizing_machine_id, preheat_1_employee_id, preheat_2_employee_id, austenitizing_employee_id, batch_process_header_id, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('preheat_1_temperature, preheat_1_holding_time, preheat_1_start_time, preheat_1_finish_time, preheat_2_temperature, preheat_2_holding_time, preheat_2_start_time, preheat_2_finish_time, austenitizing_temperature, austenitizing_holding_time, austenitizing_start_time, austenitizing_finish_time', 'length', 'max'=>60),
			array('preheat_2_date, note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, preheat_1_temperature, preheat_1_holding_time, preheat_1_start_time, preheat_1_finish_time, preheat_1_date, preheat_2_temperature, preheat_2_holding_time, preheat_2_start_time, preheat_2_finish_time, preheat_2_date, austenitizing_temperature, austenitizing_holding_time, austenitizing_start_time, austenitizing_finish_time, austenitizing_date, note, preheat_1_machine_id, preheat_2_machine_id, austenitizing_machine_id, preheat_1_employee_id, preheat_2_employee_id, austenitizing_employee_id, batch_process_header_id, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'preheat1Machine' => array(self::BELONGS_TO, 'Machine', 'preheat_1_machine_id'),
			'preheat2Machine' => array(self::BELONGS_TO, 'Machine', 'preheat_2_machine_id'),
			'austenitizingMachine' => array(self::BELONGS_TO, 'Machine', 'austenitizing_machine_id'),
			'preheat1Employee' => array(self::BELONGS_TO, 'Employee', 'preheat_1_employee_id'),
			'preheat2Employee' => array(self::BELONGS_TO, 'Employee', 'preheat_2_employee_id'),
			'austenitizingEmployee' => array(self::BELONGS_TO, 'Employee', 'austenitizing_employee_id'),
			'batchProcessHeader' => array(self::BELONGS_TO, 'BatchProcessHeader', 'batch_process_header_id'),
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
			'preheat_1_temperature' => 'Preheat 1 Temperature',
			'preheat_1_holding_time' => 'Preheat 1 Holding Time',
			'preheat_1_start_time' => 'Preheat 1 Start Time',
			'preheat_1_finish_time' => 'Preheat 1 Finish Time',
			'preheat_1_date' => 'Preheat 1 Date',
			'preheat_2_temperature' => 'Preheat 2 Temperature',
			'preheat_2_holding_time' => 'Preheat 2 Holding Time',
			'preheat_2_start_time' => 'Preheat 2 Start Time',
			'preheat_2_finish_time' => 'Preheat 2 Finish Time',
			'preheat_2_date' => 'Preheat 2 Date',
			'austenitizing_temperature' => 'Austenitizing Temperature',
			'austenitizing_holding_time' => 'Austenitizing Holding Time',
			'austenitizing_start_time' => 'Austenitizing Start Time',
			'austenitizing_finish_time' => 'Austenitizing Finish Time',
			'austenitizing_date' => 'Austenitizing Date',
			'note' => 'Note',
			'preheat_1_machine_id' => 'Preheat 1 Machine',
			'preheat_2_machine_id' => 'Preheat 2 Machine',
			'austenitizing_machine_id' => 'Austenitizing Machine',
			'preheat_1_employee_id' => 'Preheat 1 Employee',
			'preheat_2_employee_id' => 'Preheat 2 Employee',
			'austenitizing_employee_id' => 'Austenitizing Employee',
			'batch_process_header_id' => 'Batch Process Header',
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
		$criteria->compare('t.preheat_1_temperature', $this->preheat_1_temperature, true);
		$criteria->compare('t.preheat_1_holding_time', $this->preheat_1_holding_time, true);
		$criteria->compare('t.preheat_1_start_time', $this->preheat_1_start_time, true);
		$criteria->compare('t.preheat_1_finish_time', $this->preheat_1_finish_time, true);
		$criteria->compare('t.preheat_1_date', $this->preheat_1_date, true);
		$criteria->compare('t.preheat_2_temperature', $this->preheat_2_temperature, true);
		$criteria->compare('t.preheat_2_holding_time', $this->preheat_2_holding_time, true);
		$criteria->compare('t.preheat_2_start_time', $this->preheat_2_start_time, true);
		$criteria->compare('t.preheat_2_finish_time', $this->preheat_2_finish_time, true);
		$criteria->compare('t.preheat_2_date', $this->preheat_2_date, true);
		$criteria->compare('t.austenitizing_temperature', $this->austenitizing_temperature, true);
		$criteria->compare('t.austenitizing_holding_time', $this->austenitizing_holding_time, true);
		$criteria->compare('t.austenitizing_start_time', $this->austenitizing_start_time, true);
		$criteria->compare('t.austenitizing_finish_time', $this->austenitizing_finish_time, true);
		$criteria->compare('t.austenitizing_date', $this->austenitizing_date, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.preheat_1_machine_id', $this->preheat_1_machine_id);
		$criteria->compare('t.preheat_2_machine_id', $this->preheat_2_machine_id);
		$criteria->compare('t.austenitizing_machine_id', $this->austenitizing_machine_id);
		$criteria->compare('t.preheat_1_employee_id', $this->preheat_1_employee_id);
		$criteria->compare('t.preheat_2_employee_id', $this->preheat_2_employee_id);
		$criteria->compare('t.austenitizing_employee_id', $this->austenitizing_employee_id);
		$criteria->compare('t.batch_process_header_id', $this->batch_process_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
