<?php

/**
 * @property integer $id
 * @property string $amount
 * @property string $memo
 * @property integer $sale_payment_header_id
 * @property integer $order_transaction_header_id
 * @property integer $account_id
 * @property integer $is_tax_income
 * @property integer $is_inactive
 *
 * @property SalePaymentHeader $salePaymentHeader
 * @property OrderTransactionHeader $orderTransactionHeader
 * @property Account $account
 */
class SalePaymentDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_sale_payment_detail';
	}

	public function rules()
	{
		return array(
			array('sale_payment_header_id, order_transaction_header_id, account_id', 'required'),
			array('sale_payment_header_id, order_transaction_header_id, account_id, is_tax_income, is_inactive', 'numerical', 'integerOnly'=>true),
			array('amount', 'length', 'max'=>18),
			array('memo', 'length', 'max'=>255),
			// The following rule is used by search().
			array('id, amount, memo, sale_payment_header_id, order_transaction_header_id, account_id, is_tax_income, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'salePaymentHeader' => array(self::BELONGS_TO, 'SalePaymentHeader', 'sale_payment_header_id'),
			'orderTransactionHeader' => array(self::BELONGS_TO, 'OrderTransactionHeader', 'order_transaction_header_id'),
			'account' => array(self::BELONGS_TO, 'Account', 'account_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'amount' => 'Amount',
			'memo' => 'Memo',
			'sale_payment_header_id' => 'Sale Payment Header',
			'order_transaction_header_id' => 'Order Transaction Header',
			'account_id' => 'Account',
			'is_tax_income' => 'Is Tax Income',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.amount', $this->amount, true);
		$criteria->compare('t.memo', $this->memo, true);
		$criteria->compare('t.sale_payment_header_id', $this->sale_payment_header_id);
		$criteria->compare('t.order_transaction_header_id', $this->order_transaction_header_id);
		$criteria->compare('t.account_id', $this->account_id);
		$criteria->compare('t.is_tax_income', $this->is_tax_income);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
