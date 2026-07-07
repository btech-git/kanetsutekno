<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $is_using_depth
 * @property integer $is_inactive
 *
 * @property BatchProcessDetail[] $batchProcessDetails
 * @property OrderReceiveDetail[] $orderReceiveDetails
 * @property PricingType[] $pricingTypes
 * @property SaleOrder[] $saleOrders
 */
class ProcessTypeBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_process_type';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('is_using_depth, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, name, is_using_depth, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'batchProcessDetails' => array(self::HAS_MANY, 'BatchProcessDetail', 'process_type_id'),
			'orderReceiveDetails' => array(self::HAS_MANY, 'OrderReceiveDetail', 'process_type_id'),
			'pricingTypes' => array(self::HAS_MANY, 'PricingType', 'process_type_id'),
			'saleOrders' => array(self::HAS_MANY, 'SaleOrder', 'process_type_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'is_using_depth' => 'Is Using Depth',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.is_using_depth', $this->is_using_depth);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
