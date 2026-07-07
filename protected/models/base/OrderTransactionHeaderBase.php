<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $date_shipment
 * @property string $date_approval
 * @property string $reference_number
 * @property string $customer_invoice
 * @property string $tax_invoice_number
 * @property string $discount
 * @property string $note
 * @property string $grand_total
 * @property string $total_payment
 * @property integer $order_receive_header_id
 * @property integer $customer_id_billing
 * @property integer $customer_id_shipping
 * @property integer $employee_id_salesman
 * @property integer $admin_id
 * @property integer $admin_id_approval
 * @property integer $is_tax
 * @property integer $is_tax_included
 * @property integer $is_approved
 * @property integer $is_printed
 * @property integer $is_inactive
 *
 * @property DeliveryHeader[] $deliveryHeaders
 * @property OrderTransactionDetail[] $orderTransactionDetails
 * @property OrderReceiveHeader $orderReceiveHeader
 * @property Customer $customerIdBilling
 * @property Customer $customerIdShipping
 * @property Admin $admin
 * @property Employee $employeeIdSalesman
 * @property SalePaymentDetail[] $salePaymentDetails
 */
class OrderTransactionHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkn_order_transaction_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, date_shipment, order_receive_header_id, customer_id_billing, customer_id_shipping, employee_id_salesman, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, order_receive_header_id, customer_id_billing, customer_id_shipping, employee_id_salesman, admin_id, admin_id_approval, is_tax, is_tax_included, is_approved, is_printed, is_inactive', 'numerical', 'integerOnly'=>true),
			array('reference_number', 'length', 'max'=>20),
			array('customer_invoice, tax_invoice_number', 'length', 'max'=>60),
			array('discount, grand_total, total_payment', 'length', 'max'=>18),
			array('date_approval, note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, date_shipment, date_approval, reference_number, customer_invoice, tax_invoice_number, discount, note, grand_total, total_payment, order_receive_header_id, customer_id_billing, customer_id_shipping, employee_id_salesman, admin_id, admin_id_approval, is_tax, is_tax_included, is_approved, is_printed, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'deliveryHeaders' => array(self::HAS_MANY, 'DeliveryHeader', 'order_transaction_header_id'),
			'orderTransactionDetails' => array(self::HAS_MANY, 'OrderTransactionDetail', 'order_transaction_header_id'),
			'orderReceiveHeader' => array(self::BELONGS_TO, 'OrderReceiveHeader', 'order_receive_header_id'),
			'customerIdBilling' => array(self::BELONGS_TO, 'Customer', 'customer_id_billing'),
			'customerIdShipping' => array(self::BELONGS_TO, 'Customer', 'customer_id_shipping'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'employeeIdSalesman' => array(self::BELONGS_TO, 'Employee', 'employee_id_salesman'),
			'salePaymentDetails' => array(self::HAS_MANY, 'SalePaymentDetail', 'order_transaction_header_id'),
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
			'date_shipment' => 'Date Shipment',
			'date_approval' => 'Date Approval',
			'reference_number' => 'Reference Number',
			'customer_invoice' => 'Customer Invoice',
			'tax_invoice_number' => 'Tax Invoice Number',
			'discount' => 'Discount',
			'note' => 'Note',
			'grand_total' => 'Grand Total',
			'total_payment' => 'Total Payment',
			'order_receive_header_id' => 'Order Receive Header',
			'customer_id_billing' => 'Customer Id Billing',
			'customer_id_shipping' => 'Customer Id Shipping',
			'employee_id_salesman' => 'Employee Id Salesman',
			'admin_id' => 'Admin',
			'admin_id_approval' => 'Admin Id Approval',
			'is_tax' => 'Is Tax',
			'is_tax_included' => 'Is Tax Included',
			'is_approved' => 'Is Approved',
			'is_printed' => 'Is Printed',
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
		$criteria->compare('t.date_shipment', $this->date_shipment, true);
		$criteria->compare('t.date_approval', $this->date_approval, true);
		$criteria->compare('t.reference_number', $this->reference_number, true);
		$criteria->compare('t.customer_invoice', $this->customer_invoice, true);
		$criteria->compare('t.tax_invoice_number', $this->tax_invoice_number, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.grand_total', $this->grand_total, true);
		$criteria->compare('t.total_payment', $this->total_payment, true);
		$criteria->compare('t.order_receive_header_id', $this->order_receive_header_id);
		$criteria->compare('t.customer_id_billing', $this->customer_id_billing);
		$criteria->compare('t.customer_id_shipping', $this->customer_id_shipping);
		$criteria->compare('t.employee_id_salesman', $this->employee_id_salesman);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.admin_id_approval', $this->admin_id_approval);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_tax_included', $this->is_tax_included);
		$criteria->compare('t.is_approved', $this->is_approved);
		$criteria->compare('t.is_printed', $this->is_printed);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
