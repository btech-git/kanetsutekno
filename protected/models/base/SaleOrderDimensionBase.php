<?php

/**
 * @property integer $id
 * @property string $measurement
 * @property integer $quantity
 * @property integer $sale_order_id
 * @property integer $is_inactive
 *
 * @property SaleOrder $saleOrder
 */
class SaleOrderDimensionBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_sale_order_dimension';
	}

	public function rules()
	{
		return array(
			array('measurement, sale_order_id', 'required'),
			array('quantity, sale_order_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('measurement', 'length', 'max'=>255),
			// The following rule is used by search().
			array('id, measurement, quantity, sale_order_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'saleOrder' => array(self::BELONGS_TO, 'SaleOrder', 'sale_order_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'measurement' => 'Measurement',
			'quantity' => 'Quantity',
			'sale_order_id' => 'Sale Order',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.measurement', $this->measurement, true);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.sale_order_id', $this->sale_order_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
