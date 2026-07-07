<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $reference_number
 * @property string $material_hardness
 * @property string $unit_price_1
 * @property string $unit_price_2
 * @property string $unit_price_3
 * @property string $unit_price_4
 * @property string $unit_price_5
 * @property string $unit_price_6
 * @property string $unit_price_7
 * @property string $discount_1
 * @property string $discount_2
 * @property string $discount_3
 * @property string $discount_4
 * @property string $discount_5
 * @property string $discount_6
 * @property string $discount_7
 * @property string $discount_global
 * @property string $note
 * @property integer $sale_order_id
 * @property integer $customer_id_billing
 * @property integer $customer_id_shipping
 * @property integer $customer_pricing_type_id_1
 * @property integer $customer_pricing_type_id_2
 * @property integer $customer_pricing_type_id_3
 * @property integer $customer_pricing_type_id_4
 * @property integer $customer_pricing_type_id_5
 * @property integer $customer_pricing_type_id_6
 * @property integer $customer_pricing_type_id_7
 * @property integer $admin_id
 * @property integer $is_tax
 * @property integer $is_inactive
 *
 * @property DeliveryHeader[] $deliveryHeaders
 * @property SaleOrder $saleOrder
 * @property CustomerPricingType $customerPricingTypeId1
 * @property Customer $customerIdBilling
 * @property Customer $customerIdShipping
 * @property Admin $admin
 * @property CustomerPricingType $customerPricingTypeId2
 * @property CustomerPricingType $customerPricingTypeId3
 * @property CustomerPricingType $customerPricingTypeId4
 * @property CustomerPricingType $customerPricingTypeId5
 * @property CustomerPricingType $customerPricingTypeId6
 * @property CustomerPricingType $customerPricingTypeId7
 */
class TransactionOrderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkn_transaction_order';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, sale_order_id, customer_id_billing, customer_id_shipping, customer_pricing_type_id_1, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, sale_order_id, customer_id_billing, customer_id_shipping, customer_pricing_type_id_1, customer_pricing_type_id_2, customer_pricing_type_id_3, customer_pricing_type_id_4, customer_pricing_type_id_5, customer_pricing_type_id_6, customer_pricing_type_id_7, admin_id, is_tax, is_inactive', 'numerical', 'integerOnly'=>true),
			array('reference_number', 'length', 'max'=>20),
			array('material_hardness', 'length', 'max'=>60),
			array('unit_price_1, unit_price_2, unit_price_3, unit_price_4, unit_price_5, unit_price_6, unit_price_7', 'length', 'max'=>18),
			array('discount_1, discount_2, discount_3, discount_4, discount_5, discount_6, discount_7, discount_global', 'length', 'max'=>10),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, reference_number, material_hardness, unit_price_1, unit_price_2, unit_price_3, unit_price_4, unit_price_5, unit_price_6, unit_price_7, discount_1, discount_2, discount_3, discount_4, discount_5, discount_6, discount_7, discount_global, note, sale_order_id, customer_id_billing, customer_id_shipping, customer_pricing_type_id_1, customer_pricing_type_id_2, customer_pricing_type_id_3, customer_pricing_type_id_4, customer_pricing_type_id_5, customer_pricing_type_id_6, customer_pricing_type_id_7, admin_id, is_tax, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'deliveryHeaders' => array(self::HAS_MANY, 'DeliveryHeader', 'transaction_order_id'),
			'saleOrder' => array(self::BELONGS_TO, 'SaleOrder', 'sale_order_id'),
			'customerPricingTypeId1' => array(self::BELONGS_TO, 'CustomerPricingType', 'customer_pricing_type_id_1'),
			'customerIdBilling' => array(self::BELONGS_TO, 'Customer', 'customer_id_billing'),
			'customerIdShipping' => array(self::BELONGS_TO, 'Customer', 'customer_id_shipping'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'customerPricingTypeId2' => array(self::BELONGS_TO, 'CustomerPricingType', 'customer_pricing_type_id_2'),
			'customerPricingTypeId3' => array(self::BELONGS_TO, 'CustomerPricingType', 'customer_pricing_type_id_3'),
			'customerPricingTypeId4' => array(self::BELONGS_TO, 'CustomerPricingType', 'customer_pricing_type_id_4'),
			'customerPricingTypeId5' => array(self::BELONGS_TO, 'CustomerPricingType', 'customer_pricing_type_id_5'),
			'customerPricingTypeId6' => array(self::BELONGS_TO, 'CustomerPricingType', 'customer_pricing_type_id_6'),
			'customerPricingTypeId7' => array(self::BELONGS_TO, 'CustomerPricingType', 'customer_pricing_type_id_7'),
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
			'reference_number' => 'Reference Number',
			'material_hardness' => 'Material Hardness',
			'unit_price_1' => 'Unit Price 1',
			'unit_price_2' => 'Unit Price 2',
			'unit_price_3' => 'Unit Price 3',
			'unit_price_4' => 'Unit Price 4',
			'unit_price_5' => 'Unit Price 5',
			'unit_price_6' => 'Unit Price 6',
			'unit_price_7' => 'Unit Price 7',
			'discount_1' => 'Discount 1',
			'discount_2' => 'Discount 2',
			'discount_3' => 'Discount 3',
			'discount_4' => 'Discount 4',
			'discount_5' => 'Discount 5',
			'discount_6' => 'Discount 6',
			'discount_7' => 'Discount 7',
			'discount_global' => 'Discount Global',
			'note' => 'Note',
			'sale_order_id' => 'Sale Order',
			'customer_id_billing' => 'Customer Id Billing',
			'customer_id_shipping' => 'Customer Id Shipping',
			'customer_pricing_type_id_1' => 'Customer Pricing Type Id 1',
			'customer_pricing_type_id_2' => 'Customer Pricing Type Id 2',
			'customer_pricing_type_id_3' => 'Customer Pricing Type Id 3',
			'customer_pricing_type_id_4' => 'Customer Pricing Type Id 4',
			'customer_pricing_type_id_5' => 'Customer Pricing Type Id 5',
			'customer_pricing_type_id_6' => 'Customer Pricing Type Id 6',
			'customer_pricing_type_id_7' => 'Customer Pricing Type Id 7',
			'admin_id' => 'Admin',
			'is_tax' => 'Is Tax',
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
		$criteria->compare('t.reference_number', $this->reference_number, true);
		$criteria->compare('t.material_hardness', $this->material_hardness, true);
		$criteria->compare('t.unit_price_1', $this->unit_price_1, true);
		$criteria->compare('t.unit_price_2', $this->unit_price_2, true);
		$criteria->compare('t.unit_price_3', $this->unit_price_3, true);
		$criteria->compare('t.unit_price_4', $this->unit_price_4, true);
		$criteria->compare('t.unit_price_5', $this->unit_price_5, true);
		$criteria->compare('t.unit_price_6', $this->unit_price_6, true);
		$criteria->compare('t.unit_price_7', $this->unit_price_7, true);
		$criteria->compare('t.discount_1', $this->discount_1, true);
		$criteria->compare('t.discount_2', $this->discount_2, true);
		$criteria->compare('t.discount_3', $this->discount_3, true);
		$criteria->compare('t.discount_4', $this->discount_4, true);
		$criteria->compare('t.discount_5', $this->discount_5, true);
		$criteria->compare('t.discount_6', $this->discount_6, true);
		$criteria->compare('t.discount_7', $this->discount_7, true);
		$criteria->compare('t.discount_global', $this->discount_global, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.sale_order_id', $this->sale_order_id);
		$criteria->compare('t.customer_id_billing', $this->customer_id_billing);
		$criteria->compare('t.customer_id_shipping', $this->customer_id_shipping);
		$criteria->compare('t.customer_pricing_type_id_1', $this->customer_pricing_type_id_1);
		$criteria->compare('t.customer_pricing_type_id_2', $this->customer_pricing_type_id_2);
		$criteria->compare('t.customer_pricing_type_id_3', $this->customer_pricing_type_id_3);
		$criteria->compare('t.customer_pricing_type_id_4', $this->customer_pricing_type_id_4);
		$criteria->compare('t.customer_pricing_type_id_5', $this->customer_pricing_type_id_5);
		$criteria->compare('t.customer_pricing_type_id_6', $this->customer_pricing_type_id_6);
		$criteria->compare('t.customer_pricing_type_id_7', $this->customer_pricing_type_id_7);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
