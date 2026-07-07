<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $username
 * @property string $password
 * @property string $salt
 * @property string $note
 * @property integer $is_inactive
 *
 * @property BatchProcessHeader[] $batchProcessHeaders
 * @property CertificateHeader[] $certificateHeaders
 * @property DeliveryHeader[] $deliveryHeaders
 * @property DepositHeader[] $depositHeaders
 * @property ExpenseHeader[] $expenseHeaders
 * @property JournalVoucherHeader[] $journalVoucherHeaders
 * @property OrderReceiveHeader[] $orderReceiveHeaders
 * @property OrderTransactionHeader[] $orderTransactionHeaders
 * @property ProcessHeating[] $processHeatings
 * @property ProcessTempering1Header[] $processTempering1Headers
 * @property ProcessTempering2Header[] $processTempering2Headers
 * @property ProcessTempering3Header[] $processTempering3Headers
 * @property PurchaseInvoiceHeader[] $purchaseInvoiceHeaders
 * @property PurchaseOrderHeader[] $purchaseOrderHeaders
 * @property PurchasePaymentHeader[] $purchasePaymentHeaders
 * @property ReceiveHeader[] $receiveHeaders
 * @property SaleInvoiceHeader[] $saleInvoiceHeaders
 * @property SaleOrder[] $saleOrders
 * @property SalePaymentHeader[] $salePaymentHeaders
 * @property TransactionOrder[] $transactionOrders
 * @property WorkOrderHeader[] $workOrderHeaders
 */
class AdminBase extends ActiveRecord
{
    public $current_password = '';
    public $new_password = '';
    public $confirm_password = '';
    public $roles = array();

	public function tableName()
	{
		return 'tblkn_admin';
	}

	public function rules()
	{
		return array(
			array('name, username, password, salt', 'required'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, username', 'length', 'max'=>255),
			array('password', 'length', 'max'=>40),
			array('salt', 'length', 'max'=>32),
			array('note, roles', 'safe'),
            
            //rules for password
            array('current_password, new_password, confirm_password', 'length', 'max' => 40),
            array('new_password, confirm_password', 'required', 'on' => 'insert, changePassword'),
            array('confirm_password', 'compare', 'compareAttribute' => 'new_password', 'on' => 'insert, changePassword'),
            array('current_password', 'required', 'on' => 'changePassword'),
            array('current_password', 'authenticatePassword', 'on' => 'changePassword'),
            
			// The following rule is used by search().
			array('id, name, username, password, salt, note, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'batchProcessHeaders' => array(self::HAS_MANY, 'BatchProcessHeader', 'admin_id'),
			'certificateHeaders' => array(self::HAS_MANY, 'CertificateHeader', 'admin_id'),
			'deliveryHeaders' => array(self::HAS_MANY, 'DeliveryHeader', 'admin_id'),
			'depositHeaders' => array(self::HAS_MANY, 'DepositHeader', 'admin_id'),
			'expenseHeaders' => array(self::HAS_MANY, 'ExpenseHeader', 'admin_id'),
			'journalVoucherHeaders' => array(self::HAS_MANY, 'JournalVoucherHeader', 'admin_id'),
			'orderReceiveHeaders' => array(self::HAS_MANY, 'OrderReceiveHeader', 'admin_id'),
			'orderTransactionHeaders' => array(self::HAS_MANY, 'OrderTransactionHeader', 'admin_id'),
			'processHeatings' => array(self::HAS_MANY, 'ProcessHeating', 'admin_id'),
			'processTempering1Headers' => array(self::HAS_MANY, 'ProcessTempering1Header', 'admin_id'),
			'processTempering2Headers' => array(self::HAS_MANY, 'ProcessTempering2Header', 'admin_id'),
			'processTempering3Headers' => array(self::HAS_MANY, 'ProcessTempering3Header', 'admin_id'),
			'purchaseInvoiceHeaders' => array(self::HAS_MANY, 'PurchaseInvoiceHeader', 'admin_id'),
			'purchaseOrderHeaders' => array(self::HAS_MANY, 'PurchaseOrderHeader', 'admin_id'),
			'purchasePaymentHeaders' => array(self::HAS_MANY, 'PurchasePaymentHeader', 'admin_id'),
			'receiveHeaders' => array(self::HAS_MANY, 'ReceiveHeader', 'admin_id'),
			'saleInvoiceHeaders' => array(self::HAS_MANY, 'SaleInvoiceHeader', 'admin_id'),
			'saleOrders' => array(self::HAS_MANY, 'SaleOrder', 'admin_id'),
			'salePaymentHeaders' => array(self::HAS_MANY, 'SalePaymentHeader', 'admin_id'),
			'transactionOrders' => array(self::HAS_MANY, 'TransactionOrder', 'admin_id'),
			'workOrderHeaders' => array(self::HAS_MANY, 'WorkOrderHeader', 'admin_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'username' => 'Username',
			'password' => 'Password',
			'salt' => 'Salt',
			'note' => 'Note',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.username', $this->username, true);
		$criteria->compare('t.password', $this->password, true);
		$criteria->compare('t.salt', $this->salt, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
