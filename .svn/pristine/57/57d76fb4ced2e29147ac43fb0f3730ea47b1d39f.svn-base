<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $delivery_number_reference
 * @property string $part_name_1
 * @property integer $quantity_1
 * @property string $weight_1
 * @property string $part_name_2
 * @property integer $quantity_2
 * @property string $weight_2
 * @property string $part_name_3
 * @property integer $quantity_3
 * @property string $weight_3
 * @property string $part_name_4
 * @property integer $quantity_4
 * @property string $weight_4
 * @property string $part_name_5
 * @property integer $quantity_5
 * @property string $weight_5
 * @property string $part_name_6
 * @property integer $quantity_6
 * @property string $weight_6
 * @property string $part_name_7
 * @property integer $quantity_7
 * @property string $weight_7
 * @property string $material_hardness
 * @property string $filename
 * @property string $engineering_history
 * @property string $note
 * @property integer $order_receive_header_id
 * @property integer $customer_id
 * @property integer $process_type_id
 * @property integer $material_equivalent_id
 * @property integer $material_thickness_id
 * @property integer $nitriding_depth_id
 * @property integer $admin_id
 * @property integer $material_doubtful
 * @property integer $design
 * @property integer $wire_cut
 * @property integer $asymmetrical_design
 * @property integer $nitriding_processed
 * @property integer $risk
 * @property integer $is_hardness
 * @property integer $is_flame_harden
 * @property integer $is_inactive
 *
 * @property Customer $customer
 * @property ProcessType $processType
 * @property MaterialThickness $materialThickness
 * @property MaterialEquivalent $materialEquivalent
 * @property Admin $admin
 * @property NitridingDepth $nitridingDepth
 * @property OrderReceiveHeader $orderReceiveHeader
 * @property SaleOrderDimension[] $saleOrderDimensions
 * @property SaleOrderReceive[] $saleOrderReceives
 * @property TransactionOrder[] $transactionOrders
 * @property WorkOrderHeader[] $workOrderHeaders
 */
class SaleOrderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkn_sale_order';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, order_receive_header_id, customer_id, process_type_id, material_equivalent_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, quantity_1, quantity_2, quantity_3, quantity_4, quantity_5, quantity_6, quantity_7, order_receive_header_id, customer_id, process_type_id, material_equivalent_id, material_thickness_id, nitriding_depth_id, admin_id, material_doubtful, design, wire_cut, asymmetrical_design, nitriding_processed, risk, is_hardness, is_flame_harden, is_inactive', 'numerical', 'integerOnly'=>true),
			array('delivery_number_reference, part_name_1, part_name_2, part_name_3, part_name_4, part_name_5, part_name_6, part_name_7, material_hardness', 'length', 'max'=>255),
			array('weight_1, weight_2, weight_3, weight_4, weight_5, weight_6, weight_7', 'length', 'max'=>10),
			array('filename', 'length', 'max'=>200),
			array('engineering_history, note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, delivery_number_reference, part_name_1, quantity_1, weight_1, part_name_2, quantity_2, weight_2, part_name_3, quantity_3, weight_3, part_name_4, quantity_4, weight_4, part_name_5, quantity_5, weight_5, part_name_6, quantity_6, weight_6, part_name_7, quantity_7, weight_7, material_hardness, filename, engineering_history, note, order_receive_header_id, customer_id, process_type_id, material_equivalent_id, material_thickness_id, nitriding_depth_id, admin_id, material_doubtful, design, wire_cut, asymmetrical_design, nitriding_processed, risk, is_hardness, is_flame_harden, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
			'processType' => array(self::BELONGS_TO, 'ProcessType', 'process_type_id'),
			'materialThickness' => array(self::BELONGS_TO, 'MaterialThickness', 'material_thickness_id'),
			'materialEquivalent' => array(self::BELONGS_TO, 'MaterialEquivalent', 'material_equivalent_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'nitridingDepth' => array(self::BELONGS_TO, 'NitridingDepth', 'nitriding_depth_id'),
			'orderReceiveHeader' => array(self::BELONGS_TO, 'OrderReceiveHeader', 'order_receive_header_id'),
			'saleOrderDimensions' => array(self::HAS_MANY, 'SaleOrderDimension', 'sale_order_id'),
			'saleOrderReceives' => array(self::HAS_MANY, 'SaleOrderReceive', 'sale_order_id'),
			'transactionOrders' => array(self::HAS_MANY, 'TransactionOrder', 'sale_order_id'),
			'workOrderHeaders' => array(self::HAS_MANY, 'WorkOrderHeader', 'sale_order_id'),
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
			'delivery_number_reference' => 'Delivery Number Reference',
			'part_name_1' => 'Part Name 1',
			'quantity_1' => 'Quantity 1',
			'weight_1' => 'Weight 1',
			'part_name_2' => 'Part Name 2',
			'quantity_2' => 'Quantity 2',
			'weight_2' => 'Weight 2',
			'part_name_3' => 'Part Name 3',
			'quantity_3' => 'Quantity 3',
			'weight_3' => 'Weight 3',
			'part_name_4' => 'Part Name 4',
			'quantity_4' => 'Quantity 4',
			'weight_4' => 'Weight 4',
			'part_name_5' => 'Part Name 5',
			'quantity_5' => 'Quantity 5',
			'weight_5' => 'Weight 5',
			'part_name_6' => 'Part Name 6',
			'quantity_6' => 'Quantity 6',
			'weight_6' => 'Weight 6',
			'part_name_7' => 'Part Name 7',
			'quantity_7' => 'Quantity 7',
			'weight_7' => 'Weight 7',
			'material_hardness' => 'Material Hardness',
			'filename' => 'Filename',
			'engineering_history' => 'Engineering History',
			'note' => 'Note',
			'order_receive_header_id' => 'Order Receive Header',
			'customer_id' => 'Customer',
			'process_type_id' => 'Process Type',
			'material_equivalent_id' => 'Material Equivalent',
			'material_thickness_id' => 'Material Thickness',
			'nitriding_depth_id' => 'Nitriding Depth',
			'admin_id' => 'Admin',
			'material_doubtful' => 'Material Doubtful',
			'design' => 'Design',
			'wire_cut' => 'Wire Cut',
			'asymmetrical_design' => 'Asymmetrical Design',
			'nitriding_processed' => 'Nitriding Processed',
			'risk' => 'Risk',
			'is_hardness' => 'Is Hardness',
			'is_flame_harden' => 'Is Flame Harden',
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
		$criteria->compare('t.delivery_number_reference', $this->delivery_number_reference, true);
		$criteria->compare('t.part_name_1', $this->part_name_1, true);
		$criteria->compare('t.quantity_1', $this->quantity_1);
		$criteria->compare('t.weight_1', $this->weight_1, true);
		$criteria->compare('t.part_name_2', $this->part_name_2, true);
		$criteria->compare('t.quantity_2', $this->quantity_2);
		$criteria->compare('t.weight_2', $this->weight_2, true);
		$criteria->compare('t.part_name_3', $this->part_name_3, true);
		$criteria->compare('t.quantity_3', $this->quantity_3);
		$criteria->compare('t.weight_3', $this->weight_3, true);
		$criteria->compare('t.part_name_4', $this->part_name_4, true);
		$criteria->compare('t.quantity_4', $this->quantity_4);
		$criteria->compare('t.weight_4', $this->weight_4, true);
		$criteria->compare('t.part_name_5', $this->part_name_5, true);
		$criteria->compare('t.quantity_5', $this->quantity_5);
		$criteria->compare('t.weight_5', $this->weight_5, true);
		$criteria->compare('t.part_name_6', $this->part_name_6, true);
		$criteria->compare('t.quantity_6', $this->quantity_6);
		$criteria->compare('t.weight_6', $this->weight_6, true);
		$criteria->compare('t.part_name_7', $this->part_name_7, true);
		$criteria->compare('t.quantity_7', $this->quantity_7);
		$criteria->compare('t.weight_7', $this->weight_7, true);
		$criteria->compare('t.material_hardness', $this->material_hardness, true);
		$criteria->compare('t.filename', $this->filename, true);
		$criteria->compare('t.engineering_history', $this->engineering_history, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.order_receive_header_id', $this->order_receive_header_id);
		$criteria->compare('t.customer_id', $this->customer_id);
		$criteria->compare('t.process_type_id', $this->process_type_id);
		$criteria->compare('t.material_equivalent_id', $this->material_equivalent_id);
		$criteria->compare('t.material_thickness_id', $this->material_thickness_id);
		$criteria->compare('t.nitriding_depth_id', $this->nitriding_depth_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.material_doubtful', $this->material_doubtful);
		$criteria->compare('t.design', $this->design);
		$criteria->compare('t.wire_cut', $this->wire_cut);
		$criteria->compare('t.asymmetrical_design', $this->asymmetrical_design);
		$criteria->compare('t.nitriding_processed', $this->nitriding_processed);
		$criteria->compare('t.risk', $this->risk);
		$criteria->compare('t.is_hardness', $this->is_hardness);
		$criteria->compare('t.is_flame_harden', $this->is_flame_harden);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
