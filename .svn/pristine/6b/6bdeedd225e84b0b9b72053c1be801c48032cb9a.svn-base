<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $weight
 * @property string $filename
 * @property string $note
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property BatchProcessDetail[] $batchProcessDetails
 * @property Admin $admin
 * @property ProcessHeating[] $processHeatings
 */
class BatchProcessHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkn_batch_process_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight', 'length', 'max'=>10),
			array('filename', 'length', 'max'=>255),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, weight, filename, note, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'batchProcessDetails' => array(self::HAS_MANY, 'BatchProcessDetail', 'batch_process_header_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'processHeatings' => array(self::HAS_MANY, 'ProcessHeating', 'batch_process_header_id'),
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
			'weight' => 'Weight',
			'filename' => 'Filename',
			'note' => 'Note',
			'admin_id' => 'Admin',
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
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.filename', $this->filename, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
