<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property string $unit_price
 * @property string $discount
 * @property integer $receive_detail_id
 * @property integer $purchase_invoice_header_id
 * @property integer $is_inactive
 *
 * @property ReceiveDetail $receiveDetail
 * @property PurchaseInvoiceHeader $purchaseInvoiceHeader
 */
class PurchaseInvoiceDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_purchase_invoice_detail';
	}

	public function rules()
	{
		return array(
			array('receive_detail_id, purchase_invoice_header_id', 'required'),
			array('quantity, receive_detail_id, purchase_invoice_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('unit_price', 'length', 'max'=>18),
			array('discount', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, quantity, unit_price, discount, receive_detail_id, purchase_invoice_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'receiveDetail' => array(self::BELONGS_TO, 'ReceiveDetail', 'receive_detail_id'),
			'purchaseInvoiceHeader' => array(self::BELONGS_TO, 'PurchaseInvoiceHeader', 'purchase_invoice_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'unit_price' => 'Unit Price',
			'discount' => 'Discount',
			'receive_detail_id' => 'Receive Detail',
			'purchase_invoice_header_id' => 'Purchase Invoice Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.receive_detail_id', $this->receive_detail_id);
		$criteria->compare('t.purchase_invoice_header_id', $this->purchase_invoice_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
