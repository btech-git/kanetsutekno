<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $company
 * @property string $address
 * @property string $phone
 * @property string $fax
 * @property string $email
 * @property string $tax_registration_number
 * @property string $note
 * @property integer $employee_id_salesman
 * @property integer $payment_term_id
 * @property integer $is_suspended
 * @property integer $is_inactive
 *
 * @property Employee $employeeIdSalesman
 * @property PaymentTerm $paymentTerm
 * @property CustomerPricingType[] $customerPricingTypes
 * @property OrderReceiveHeader[] $orderReceiveHeaders
 * @property OrderTransactionHeader[] $orderTransactionHeaders
 * @property OrderTransactionHeader[] $orderTransactionHeaders1
 * @property SaleInvoiceHeader[] $saleInvoiceHeaders
 * @property SaleOrder[] $saleOrders
 * @property SalePaymentHeader[] $salePaymentHeaders
 * @property TransactionOrder[] $transactionOrders
 * @property TransactionOrder[] $transactionOrders1
 */
class CustomerBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_customer';
	}

	public function rules()
	{
		return array(
			array('company, employee_id_salesman, payment_term_id', 'required'),
			array('email', 'email'),
			array('employee_id_salesman, payment_term_id, is_suspended, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code, email, tax_registration_number', 'length', 'max'=>60),
			array('name, company, phone', 'length', 'max'=>255),
			array('fax', 'length', 'max'=>20),
			array('address, note', 'safe'),
			// The following rule is used by search().
			array('id, code, name, company, address, phone, fax, email, tax_registration_number, note, employee_id_salesman, payment_term_id, is_suspended, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'employeeIdSalesman' => array(self::BELONGS_TO, 'Employee', 'employee_id_salesman'),
			'paymentTerm' => array(self::BELONGS_TO, 'PaymentTerm', 'payment_term_id'),
			'customerPricingTypes' => array(self::HAS_MANY, 'CustomerPricingType', 'customer_id'),
			'orderReceiveHeaders' => array(self::HAS_MANY, 'OrderReceiveHeader', 'customer_id'),
			'orderTransactionHeaders' => array(self::HAS_MANY, 'OrderTransactionHeader', 'customer_id_billing'),
			'orderTransactionHeaders1' => array(self::HAS_MANY, 'OrderTransactionHeader', 'customer_id_shipping'),
			'saleInvoiceHeaders' => array(self::HAS_MANY, 'SaleInvoiceHeader', 'customer_id'),
			'saleOrders' => array(self::HAS_MANY, 'SaleOrder', 'customer_id'),
			'salePaymentHeaders' => array(self::HAS_MANY, 'SalePaymentHeader', 'customer_id'),
			'transactionOrders' => array(self::HAS_MANY, 'TransactionOrder', 'customer_id_billing'),
			'transactionOrders1' => array(self::HAS_MANY, 'TransactionOrder', 'customer_id_shipping'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'company' => 'Company',
			'address' => 'Address',
			'phone' => 'Phone',
			'fax' => 'Fax',
			'email' => 'Email',
			'tax_registration_number' => 'Tax Registration Number',
			'note' => 'Note',
			'employee_id_salesman' => 'Employee Id Salesman',
			'payment_term_id' => 'Payment Term',
			'is_suspended' => 'Is Suspended',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.company', $this->company, true);
		$criteria->compare('t.address', $this->address, true);
		$criteria->compare('t.phone', $this->phone, true);
		$criteria->compare('t.fax', $this->fax, true);
		$criteria->compare('t.email', $this->email, true);
		$criteria->compare('t.tax_registration_number', $this->tax_registration_number, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.employee_id_salesman', $this->employee_id_salesman);
		$criteria->compare('t.payment_term_id', $this->payment_term_id);
		$criteria->compare('t.is_suspended', $this->is_suspended);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
