<?php

/**
 * @property integer $id
 * @property string $weight
 * @property integer $quantity
 * @property string $unit_price
 * @property string $discount
 * @property integer $sale_invoice_header_id
 * @property integer $delivery_detail_id
 * @property integer $customer_pricing_type_id
 * @property integer $is_inactive
 *
 * @property CustomerPricingType $customerPricingType
 * @property SaleInvoiceHeader $saleInvoiceHeader
 * @property DeliveryDetail $deliveryDetail
 */
class SaleInvoiceDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_sale_invoice_detail';
	}

	public function rules()
	{
		return array(
			array('sale_invoice_header_id, delivery_detail_id, customer_pricing_type_id', 'required'),
			array('quantity, sale_invoice_header_id, delivery_detail_id, customer_pricing_type_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight, discount', 'length', 'max'=>10),
			array('unit_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, weight, quantity, unit_price, discount, sale_invoice_header_id, delivery_detail_id, customer_pricing_type_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'customerPricingType' => array(self::BELONGS_TO, 'CustomerPricingType', 'customer_pricing_type_id'),
			'saleInvoiceHeader' => array(self::BELONGS_TO, 'SaleInvoiceHeader', 'sale_invoice_header_id'),
			'deliveryDetail' => array(self::BELONGS_TO, 'DeliveryDetail', 'delivery_detail_id'),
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
			'sale_invoice_header_id' => 'Sale Invoice Header',
			'delivery_detail_id' => 'Delivery Detail',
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
		$criteria->compare('t.sale_invoice_header_id', $this->sale_invoice_header_id);
		$criteria->compare('t.delivery_detail_id', $this->delivery_detail_id);
		$criteria->compare('t.customer_pricing_type_id', $this->customer_pricing_type_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
