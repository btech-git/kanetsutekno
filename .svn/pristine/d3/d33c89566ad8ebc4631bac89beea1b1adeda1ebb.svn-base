<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property string $weight
 * @property integer $delivery_header_id
 * @property integer $certificate_header_id
 * @property integer $order_transaction_detail_id
 * @property integer $is_inactive
 *
 * @property CertificateHeader $certificateHeader
 * @property DeliveryHeader $deliveryHeader
 * @property OrderTransactionDetail $orderTransactionDetail
 * @property SaleInvoiceDetail[] $saleInvoiceDetails
 */
class DeliveryDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_delivery_detail';
	}

	public function rules()
	{
		return array(
			array('delivery_header_id, certificate_header_id, order_transaction_detail_id', 'required'),
			array('quantity, delivery_header_id, certificate_header_id, order_transaction_detail_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, quantity, weight, delivery_header_id, certificate_header_id, order_transaction_detail_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'certificateHeader' => array(self::BELONGS_TO, 'CertificateHeader', 'certificate_header_id'),
			'deliveryHeader' => array(self::BELONGS_TO, 'DeliveryHeader', 'delivery_header_id'),
			'orderTransactionDetail' => array(self::BELONGS_TO, 'OrderTransactionDetail', 'order_transaction_detail_id'),
			'saleInvoiceDetails' => array(self::HAS_MANY, 'SaleInvoiceDetail', 'delivery_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'weight' => 'Weight',
			'delivery_header_id' => 'Delivery Header',
			'certificate_header_id' => 'Certificate Header',
			'order_transaction_detail_id' => 'Order Transaction Detail',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.delivery_header_id', $this->delivery_header_id);
		$criteria->compare('t.certificate_header_id', $this->certificate_header_id);
		$criteria->compare('t.order_transaction_detail_id', $this->order_transaction_detail_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
