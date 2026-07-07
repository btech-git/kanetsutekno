<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $type
 * @property integer $is_inactive
 *
 * @property Customer[] $customers
 * @property ProcessHeating[] $processHeatings
 * @property ProcessHeating[] $processHeatings1
 * @property ProcessHeating[] $processHeatings2
 * @property ProcessTempering1Header[] $processTempering1Headers
 * @property ProcessTempering2Header[] $processTempering2Headers
 * @property ProcessTempering3Header[] $processTempering3Headers
 * @property SaleInvoiceHeader[] $saleInvoiceHeaders
 */
class EmployeeBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_employee';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('type, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, name, type, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'customers' => array(self::HAS_MANY, 'Customer', 'employee_id_salesman'),
			'processHeatings' => array(self::HAS_MANY, 'ProcessHeating', 'preheat_1_employee_id'),
			'processHeatings1' => array(self::HAS_MANY, 'ProcessHeating', 'preheat_2_employee_id'),
			'processHeatings2' => array(self::HAS_MANY, 'ProcessHeating', 'austenitizing_employee_id'),
			'processTempering1Headers' => array(self::HAS_MANY, 'ProcessTempering1Header', 'employee_id'),
			'processTempering2Headers' => array(self::HAS_MANY, 'ProcessTempering2Header', 'employee_id'),
			'processTempering3Headers' => array(self::HAS_MANY, 'ProcessTempering3Header', 'employee_id'),
			'saleInvoiceHeaders' => array(self::HAS_MANY, 'SaleInvoiceHeader', 'employee_id_salesman'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'type' => 'Type',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.type', $this->type);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
