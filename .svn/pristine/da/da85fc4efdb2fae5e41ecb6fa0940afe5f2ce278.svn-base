<?php

/**
 * @property integer $id
 * @property integer $sale_order_id
 * @property integer $order_receive_detail_id
 * @property integer $is_inactive
 *
 * @property OrderReceiveDetail $orderReceiveDetail
 * @property SaleOrder $saleOrder
 */
class SaleOrderReceiveBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_sale_order_receive';
	}

	public function rules()
	{
		return array(
			array('sale_order_id, order_receive_detail_id', 'required'),
			array('sale_order_id, order_receive_detail_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, sale_order_id, order_receive_detail_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'orderReceiveDetail' => array(self::BELONGS_TO, 'OrderReceiveDetail', 'order_receive_detail_id'),
			'saleOrder' => array(self::BELONGS_TO, 'SaleOrder', 'sale_order_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'sale_order_id' => 'Sale Order',
			'order_receive_detail_id' => 'Order Receive Detail',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.sale_order_id', $this->sale_order_id);
		$criteria->compare('t.order_receive_detail_id', $this->order_receive_detail_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
