<?php

/**
 * @property integer $id
 * @property string $selling_price
 * @property string $discount
 * @property integer $customer_id
 * @property integer $pricing_type_id
 * @property integer $is_inactive
 *
 * @property Customer $customer
 * @property PricingType $pricingType
 * @property OrderTransactionDetail[] $orderTransactionDetails
 * @property SaleInvoiceDetail[] $saleInvoiceDetails
 * @property TransactionOrder[] $transactionOrders
 * @property TransactionOrder[] $transactionOrders1
 * @property TransactionOrder[] $transactionOrders2
 * @property TransactionOrder[] $transactionOrders3
 * @property TransactionOrder[] $transactionOrders4
 * @property TransactionOrder[] $transactionOrders5
 * @property TransactionOrder[] $transactionOrders6
 */
class CustomerPricingTypeBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_customer_pricing_type';
	}

	public function rules()
	{
		return array(
			array('customer_id, pricing_type_id', 'required'),
			array('customer_id, pricing_type_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('selling_price', 'length', 'max'=>18),
			array('discount', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, selling_price, discount, customer_id, pricing_type_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
			'pricingType' => array(self::BELONGS_TO, 'PricingType', 'pricing_type_id'),
			'orderTransactionDetails' => array(self::HAS_MANY, 'OrderTransactionDetail', 'customer_pricing_type_id'),
			'saleInvoiceDetails' => array(self::HAS_MANY, 'SaleInvoiceDetail', 'customer_pricing_type_id'),
			'transactionOrders' => array(self::HAS_MANY, 'TransactionOrder', 'customer_pricing_type_id_1'),
			'transactionOrders1' => array(self::HAS_MANY, 'TransactionOrder', 'customer_pricing_type_id_2'),
			'transactionOrders2' => array(self::HAS_MANY, 'TransactionOrder', 'customer_pricing_type_id_3'),
			'transactionOrders3' => array(self::HAS_MANY, 'TransactionOrder', 'customer_pricing_type_id_4'),
			'transactionOrders4' => array(self::HAS_MANY, 'TransactionOrder', 'customer_pricing_type_id_5'),
			'transactionOrders5' => array(self::HAS_MANY, 'TransactionOrder', 'customer_pricing_type_id_6'),
			'transactionOrders6' => array(self::HAS_MANY, 'TransactionOrder', 'customer_pricing_type_id_7'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'selling_price' => 'Selling Price',
			'discount' => 'Discount',
			'customer_id' => 'Customer',
			'pricing_type_id' => 'Pricing Type',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.selling_price', $this->selling_price, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.customer_id', $this->customer_id);
		$criteria->compare('t.pricing_type_id', $this->pricing_type_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
