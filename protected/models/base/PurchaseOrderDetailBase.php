<?php

/**
 * @property integer $id
 * @property string $product_description
 * @property integer $quantity
 * @property string $unit_price
 * @property string $discount
 * @property integer $purchase_order_header_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property PurchaseOrderHeader $purchaseOrderHeader
 * @property Product $product
 * @property ReceiveDetail[] $receiveDetails
 */
class PurchaseOrderDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_purchase_order_detail';
	}

	public function rules()
	{
		return array(
			array('product_description, purchase_order_header_id, product_id', 'required'),
			array('quantity, purchase_order_header_id, product_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('product_description', 'length', 'max'=>255),
			array('unit_price', 'length', 'max'=>18),
			array('discount', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, product_description, quantity, unit_price, discount, purchase_order_header_id, product_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseOrderHeader' => array(self::BELONGS_TO, 'PurchaseOrderHeader', 'purchase_order_header_id'),
			'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
			'receiveDetails' => array(self::HAS_MANY, 'ReceiveDetail', 'purchase_order_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'product_description' => 'Product Description',
			'quantity' => 'Quantity',
			'unit_price' => 'Unit Price',
			'discount' => 'Discount',
			'purchase_order_header_id' => 'Purchase Order Header',
			'product_id' => 'Product',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.product_description', $this->product_description, true);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.purchase_order_header_id', $this->purchase_order_header_id);
		$criteria->compare('t.product_id', $this->product_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
