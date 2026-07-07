<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $tax_invoice_constant
 * @property string $note
 * @property string $discount
 * @property string $shipping_fee
 * @property string $grand_total
 * @property string $total_payment
 * @property integer $delivery_header_id
 * @property integer $customer_id
 * @property integer $employee_id_salesman
 * @property integer $admin_id
 * @property integer $is_tax
 * @property integer $is_inactive
 *
 * @property SaleInvoiceDetail[] $saleInvoiceDetails
 * @property DeliveryHeader $deliveryHeader
 * @property Admin $admin
 * @property Customer $customer
 * @property Employee $employeeIdSalesman
 * @property SalePaymentDetail[] $salePaymentDetails
 */
class SaleInvoiceHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkn_sale_invoice_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, tax_invoice_constant, delivery_header_id, customer_id, employee_id_salesman, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, delivery_header_id, customer_id, employee_id_salesman, admin_id, is_tax, is_inactive', 'numerical', 'integerOnly'=>true),
			array('tax_invoice_constant', 'length', 'max'=>255),
			array('discount, shipping_fee, grand_total, total_payment', 'length', 'max'=>18),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, tax_invoice_constant, note, discount, shipping_fee, grand_total, total_payment, delivery_header_id, customer_id, employee_id_salesman, admin_id, is_tax, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'saleInvoiceDetails' => array(self::HAS_MANY, 'SaleInvoiceDetail', 'sale_invoice_header_id'),
			'deliveryHeader' => array(self::BELONGS_TO, 'DeliveryHeader', 'delivery_header_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
			'employeeIdSalesman' => array(self::BELONGS_TO, 'Employee', 'employee_id_salesman'),
			'salePaymentDetails' => array(self::HAS_MANY, 'SalePaymentDetail', 'sale_invoice_header_id'),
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
			'tax_invoice_constant' => 'Tax Invoice Constant',
			'note' => 'Note',
			'discount' => 'Discount',
			'shipping_fee' => 'Shipping Fee',
			'grand_total' => 'Grand Total',
			'total_payment' => 'Total Payment',
			'delivery_header_id' => 'Delivery Header',
			'customer_id' => 'Customer',
			'employee_id_salesman' => 'Employee Id Salesman',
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
		$criteria->compare('t.tax_invoice_constant', $this->tax_invoice_constant, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.shipping_fee', $this->shipping_fee, true);
		$criteria->compare('t.grand_total', $this->grand_total, true);
		$criteria->compare('t.total_payment', $this->total_payment, true);
		$criteria->compare('t.delivery_header_id', $this->delivery_header_id);
		$criteria->compare('t.customer_id', $this->customer_id);
		$criteria->compare('t.employee_id_salesman', $this->employee_id_salesman);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
