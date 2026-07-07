<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property integer $temperature
 * @property integer $lead_time
 * @property string $surface_hardness_standard
 * @property string $diffusion_standard
 * @property string $compound_layer_standard
 * @property string $case_depth_standard
 * @property string $surface_hardness_result
 * @property string $diffusion_result
 * @property string $compound_layer_result
 * @property string $case_depth_result
 * @property string $depth_000
 * @property string $depth_002
 * @property string $depth_004
 * @property string $depth_006
 * @property string $depth_008
 * @property string $depth_010
 * @property string $depth_011
 * @property string $depth_012
 * @property string $depth_013
 * @property string $depth_014
 * @property string $depth_015
 * @property string $depth_016
 * @property string $depth_017
 * @property string $depth_018
 * @property string $depth_019
 * @property string $depth_020
 * @property string $depth_025
 * @property string $depth_030
 * @property string $depth_035
 * @property string $depth_040
 * @property string $filename_diffusion
 * @property string $filename_compound_layer
 * @property integer $is_inactive
 *
 * @property CertificateHeader[] $certificateHeaders
 */
class NitridingLotBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkn_nitriding_lot';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, surface_hardness_standard, diffusion_standard, compound_layer_standard, case_depth_standard, surface_hardness_result, diffusion_result, compound_layer_result, case_depth_result', 'required'),
			array('cn_ordinal, cn_month, cn_year, temperature, lead_time, is_inactive', 'numerical', 'integerOnly'=>true),
			array('surface_hardness_standard, diffusion_standard, compound_layer_standard, case_depth_standard, surface_hardness_result, diffusion_result, compound_layer_result, case_depth_result', 'length', 'max'=>20),
			array('depth_000, depth_002, depth_004, depth_006, depth_008, depth_010, depth_011, depth_012, depth_013, depth_014, depth_015, depth_016, depth_017, depth_018, depth_019, depth_020, depth_025, depth_030, depth_035, depth_040', 'length', 'max'=>10),
			array('filename_diffusion, filename_compound_layer', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, temperature, lead_time, surface_hardness_standard, diffusion_standard, compound_layer_standard, case_depth_standard, surface_hardness_result, diffusion_result, compound_layer_result, case_depth_result, depth_000, depth_002, depth_004, depth_006, depth_008, depth_010, depth_011, depth_012, depth_013, depth_014, depth_015, depth_016, depth_017, depth_018, depth_019, depth_020, depth_025, depth_030, depth_035, depth_040, filename_diffusion, filename_compound_layer, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'certificateHeaders' => array(self::HAS_MANY, 'CertificateHeader', 'nitriding_lot_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'temperature' => 'Temperature',
			'lead_time' => 'Lead Time',
			'surface_hardness_standard' => 'Surface Hardness Standard',
			'diffusion_standard' => 'Diffusion Standard',
			'compound_layer_standard' => 'Compound Layer Standard',
			'case_depth_standard' => 'Case Depth Standard',
			'surface_hardness_result' => 'Surface Hardness Result',
			'diffusion_result' => 'Diffusion Result',
			'compound_layer_result' => 'Compound Layer Result',
			'case_depth_result' => 'Case Depth Result',
			'depth_000' => 'Depth 000',
			'depth_002' => 'Depth 002',
			'depth_004' => 'Depth 004',
			'depth_006' => 'Depth 006',
			'depth_008' => 'Depth 008',
			'depth_010' => 'Depth 010',
			'depth_011' => 'Depth 011',
			'depth_012' => 'Depth 012',
			'depth_013' => 'Depth 013',
			'depth_014' => 'Depth 014',
			'depth_015' => 'Depth 015',
			'depth_016' => 'Depth 016',
			'depth_017' => 'Depth 017',
			'depth_018' => 'Depth 018',
			'depth_019' => 'Depth 019',
			'depth_020' => 'Depth 020',
			'depth_025' => 'Depth 025',
			'depth_030' => 'Depth 030',
			'depth_035' => 'Depth 035',
			'depth_040' => 'Depth 040',
			'filename_diffusion' => 'Filename Diffusion',
			'filename_compound_layer' => 'Filename Compound Layer',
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
		$criteria->compare('t.temperature', $this->temperature);
		$criteria->compare('t.lead_time', $this->lead_time);
		$criteria->compare('t.surface_hardness_standard', $this->surface_hardness_standard, true);
		$criteria->compare('t.diffusion_standard', $this->diffusion_standard, true);
		$criteria->compare('t.compound_layer_standard', $this->compound_layer_standard, true);
		$criteria->compare('t.case_depth_standard', $this->case_depth_standard, true);
		$criteria->compare('t.surface_hardness_result', $this->surface_hardness_result, true);
		$criteria->compare('t.diffusion_result', $this->diffusion_result, true);
		$criteria->compare('t.compound_layer_result', $this->compound_layer_result, true);
		$criteria->compare('t.case_depth_result', $this->case_depth_result, true);
		$criteria->compare('t.depth_000', $this->depth_000, true);
		$criteria->compare('t.depth_002', $this->depth_002, true);
		$criteria->compare('t.depth_004', $this->depth_004, true);
		$criteria->compare('t.depth_006', $this->depth_006, true);
		$criteria->compare('t.depth_008', $this->depth_008, true);
		$criteria->compare('t.depth_010', $this->depth_010, true);
		$criteria->compare('t.depth_011', $this->depth_011, true);
		$criteria->compare('t.depth_012', $this->depth_012, true);
		$criteria->compare('t.depth_013', $this->depth_013, true);
		$criteria->compare('t.depth_014', $this->depth_014, true);
		$criteria->compare('t.depth_015', $this->depth_015, true);
		$criteria->compare('t.depth_016', $this->depth_016, true);
		$criteria->compare('t.depth_017', $this->depth_017, true);
		$criteria->compare('t.depth_018', $this->depth_018, true);
		$criteria->compare('t.depth_019', $this->depth_019, true);
		$criteria->compare('t.depth_020', $this->depth_020, true);
		$criteria->compare('t.depth_025', $this->depth_025, true);
		$criteria->compare('t.depth_030', $this->depth_030, true);
		$criteria->compare('t.depth_035', $this->depth_035, true);
		$criteria->compare('t.depth_040', $this->depth_040, true);
		$criteria->compare('t.filename_diffusion', $this->filename_diffusion, true);
		$criteria->compare('t.filename_compound_layer', $this->filename_compound_layer, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
