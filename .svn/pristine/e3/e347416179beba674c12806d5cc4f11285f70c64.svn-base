<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $date_finish
 * @property string $note
 * @property integer $sale_order_id
 * @property integer $material_hardness_id
 * @property integer $nitriding_depth_id
 * @property integer $admin_id
 * @property integer $is_reprocess
 * @property integer $is_inactive
 *
 * @property BatchProcessDetail[] $batchProcessDetails
 * @property CertificateHeader[] $certificateHeaders
 * @property ProcessTempering1Detail[] $processTempering1Details
 * @property ProcessTempering2Detail[] $processTempering2Details
 * @property ProcessTempering3Detail[] $processTempering3Details
 * @property SaleOrder $saleOrder
 * @property MaterialHardness $materialHardness
 * @property Admin $admin
 * @property NitridingDepth $nitridingDepth
 */
class WorkOrderHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkn_work_order_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, date_finish, sale_order_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, sale_order_id, material_hardness_id, nitriding_depth_id, admin_id, is_reprocess, is_inactive', 'numerical', 'integerOnly'=>true),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, date_finish, note, sale_order_id, material_hardness_id, nitriding_depth_id, admin_id, is_reprocess, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'batchProcessDetails' => array(self::HAS_MANY, 'BatchProcessDetail', 'work_order_header_id'),
			'certificateHeaders' => array(self::HAS_MANY, 'CertificateHeader', 'work_order_header_id'),
			'processTempering1Details' => array(self::HAS_MANY, 'ProcessTempering1Detail', 'work_order_header_id'),
			'processTempering2Details' => array(self::HAS_MANY, 'ProcessTempering2Detail', 'work_order_header_id'),
			'processTempering3Details' => array(self::HAS_MANY, 'ProcessTempering3Detail', 'work_order_header_id'),
			'saleOrder' => array(self::BELONGS_TO, 'SaleOrder', 'sale_order_id'),
			'materialHardness' => array(self::BELONGS_TO, 'MaterialHardness', 'material_hardness_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'nitridingDepth' => array(self::BELONGS_TO, 'NitridingDepth', 'nitriding_depth_id'),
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
			'date_finish' => 'Date Finish',
			'note' => 'Note',
			'sale_order_id' => 'Sale Order',
			'material_hardness_id' => 'Material Hardness',
			'nitriding_depth_id' => 'Nitriding Depth',
			'admin_id' => 'Admin',
			'is_reprocess' => 'Is Reprocess',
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
		$criteria->compare('t.date_finish', $this->date_finish, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.sale_order_id', $this->sale_order_id);
		$criteria->compare('t.material_hardness_id', $this->material_hardness_id);
		$criteria->compare('t.nitriding_depth_id', $this->nitriding_depth_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_reprocess', $this->is_reprocess);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
