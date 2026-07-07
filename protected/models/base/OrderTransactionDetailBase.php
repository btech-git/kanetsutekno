<?php

/**
 * @property integer $id
 * @property string $weight
 * @property integer $quantity
 * @property string $unit_price
 * @property string $discount
 * @property integer $order_transaction_header_id
 * @property integer $order_receive_detail_id
 * @property integer $customer_pricing_type_id
 * @property integer $is_inactive
 *
 * @property DeliveryDetail[] $deliveryDetails
 * @property OrderReceiveDetail $orderReceiveDetail
 * @property CustomerPricingType $customerPricingType
 * @property OrderTransactionHeader $orderTransactionHeader
 */
class OrderTransactionDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_order_transaction_detail';
	}

	public function rules()
	{
		return array(
			array('order_transaction_header_id, order_receive_detail_id, customer_pricing_type_id', 'required'),
			array('quantity, order_transaction_header_id, order_receive_detail_id, customer_pricing_type_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight, discount', 'length', 'max'=>10),
			array('unit_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, weight, quantity, unit_price, discount, order_transaction_header_id, order_receive_detail_id, customer_pricing_type_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'deliveryDetails' => array(self::HAS_MANY, 'DeliveryDetail', 'order_transaction_detail_id'),
			'orderReceiveDetail' => array(self::BELONGS_TO, 'OrderReceiveDetail', 'order_receive_detail_id'),
			'customerPricingType' => array(self::BELONGS_TO, 'CustomerPricingType', 'customer_pricing_type_id'),
			'orderTransactionHeader' => array(self::BELONGS_TO, 'OrderTransactionHeader', 'order_transaction_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'weight' => 'Weight',
			'quantity' => 'Quantity',
			'unit_price' => 'Unit Price',
			'discount' => 'Discount',
			'order_transaction_header_id' => 'Order Transaction Header',
			'order_receive_detail_id' => 'Order Receive Detail',
			'customer_pricing_type_id' => 'Customer Pricing Type',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.order_transaction_header_id', $this->order_transaction_header_id);
		$criteria->compare('t.order_receive_detail_id', $this->order_receive_detail_id);
		$criteria->compare('t.customer_pricing_type_id', $this->customer_pricing_type_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
