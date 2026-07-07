<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $discount
 * @property string $note
 * @property integer $supplier_id
 * @property integer $admin_id
 * @property integer $is_tax
 * @property integer $is_income_tax
 * @property integer $is_inactive
 *
 * @property PurchaseOrderDetail[] $purchaseOrderDetails
 * @property Supplier $supplier
 * @property Admin $admin
 * @property ReceiveHeader[] $receiveHeaders
 */
class PurchaseOrderHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkn_purchase_order_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, supplier_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, supplier_id, admin_id, is_tax, is_income_tax, is_inactive', 'numerical', 'integerOnly'=>true),
			array('discount', 'length', 'max'=>10),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, discount, note, supplier_id, admin_id, is_tax, is_income_tax, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseOrderDetails' => array(self::HAS_MANY, 'PurchaseOrderDetail', 'purchase_order_header_id'),
			'supplier' => array(self::BELONGS_TO, 'Supplier', 'supplier_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'receiveHeaders' => array(self::HAS_MANY, 'ReceiveHeader', 'purchase_order_header_id'),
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
			'discount' => 'Discount',
			'note' => 'Note',
			'supplier_id' => 'Supplier',
			'admin_id' => 'Admin',
			'is_tax' => 'Is Tax',
			'is_income_tax' => 'Is Income Tax',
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
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.supplier_id', $this->supplier_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_income_tax', $this->is_income_tax);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
