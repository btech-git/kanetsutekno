<?php
$this->breadcrumbs = array(
    'Certificate' => array('workOrderList'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Certificate View<?php //echo $this->id . '/' . $this->action->id;       ?></h1>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $certificate,
    'attributes' => array(
        array(
            'label' => 'Certificate #',
            'value' => $certificate->getCodeNumber(CertificateHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($certificate, 'date'))),
        ),
		array(
            'label' => 'SO #',
            'value' => $certificate->workOrderHeader->saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT),
        ),
		array(
            'label' => 'Tanggal SO',
            'value' => CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($certificate, 'workOrderHeader.saleOrder.date'))),
        ),
        array(
            'label' => 'Customer',
            'value' => $certificate->workOrderHeader->saleOrder->customer->company,
        ),
        array(
            'label' => 'Customer SJ #',
            'value' => $certificate->workOrderHeader->saleOrder->delivery_number_reference,
        ),
		array(
            'label' => 'Quality Control',
            'value' => $certificate->samplingStatus,
        ),
		array(
            'label' => 'Final Judgement',
            'value' => $certificate->finalJudgement,
        ),
        array(
            'label' => 'Dibuat Oleh',
            'value' => $certificate->admin->name,
        ),
    ),
));
?>

<table>
	<tr style="background-color: skyblue">
        <th style="text-align: center; width: 15%">Item</th>
        <th style="text-align: center">Item Description</th>
        <th style="text-align: center; width: 15%">HRC</th>
        <th style="text-align: center; width: 10%">Total Weight (Kg)</th>
        <th style="text-align: center; width: 10%">Quantity</th>
    </tr>

	<tr style="background-color: azure">
		<td style="text-align: center">
			<?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.delivery_number_reference')); ?>
		</td>
		<td style="text-align: center">
			<?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.materialEquivalent.material.name')); ?>
		</td>

		<td style="text-align: center">
			<?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.material_hardness')); ?>
		</td>

		<td style="text-align: center">
			<?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.weight')); ?>
		</td>

		<td style="text-align: center">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate, 'workOrderHeader.saleOrder.quantity'))); ?>
		</td>
	</tr>
</table>
<br />
<?php if ((int)$certificate->workOrderHeader->saleOrder->processType->is_using_depth === 0): ?>
<table style="border: 1px solid">
	<tr>
		<td colspan="4" style="background-color: skyblue; font-weight: bold; text-align: center">
			ACTUAL PROCESS
		</td>
	</tr>
        <?php if((int)$certificate->workOrderHeader->saleOrder->process_type_id == 4):?>
	<tr>
		<td>
			Diffusion
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'diffusion_temperature')); ?> &#8451;
		</td>
		<td>
			Waktu
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'diffusion_time')); ?> menit
		</td>
	</tr>
	<tr>
		<td>
			Austenisasi
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'austenite_temperature')); ?> &#8451;
		</td>
		<td>
			Waktu
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'austenite_time')); ?> menit
		</td>
	</tr>
	<tr>
		<td>
			Tempering 1
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_1_temperature')); ?> &#8451;
		</td>
		<td>
			Waktu
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_1_time')); ?> menit
		</td>
	</tr>
	<tr>
		<td>
			Tempering 2
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_2_temperature')); ?> &#8451;
		</td>
		<td>
			Waktu
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_2_time')); ?> menit
		</td>
	</tr>
	<tr>
		<td>
			Tempering 3
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_3_temperature')); ?> &#8451;
		</td>
		<td>
			Waktu
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_3_time')); ?> menit
		</td>
	</tr>
	<tr>
		<td>
			Quenching Hardening
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'hardeningString')); ?>
		</td>
		
		<td>
			Quenching Vacuum
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'vacuumString')); ?>
		</td>
	</tr>   
        <?php else: ?>
	<tr>
		<td>
			PreHeat 1
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'preheat_1_temperature')); ?> &#8451;
		</td>
		<td>
			Waktu
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'preheat_1_time')); ?> menit
		</td>
	</tr>
	<tr>
		<td>
			PreHeat 2
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'preheat_2_temperature')); ?> &#8451;
		</td>
		<td>
			Waktu
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'preheat_2_time')); ?> menit
		</td>
	</tr>
	<tr>
		<td>
			Austenisasi
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'austenite_temperature')); ?> &#8451;
		</td>
		<td>
			Waktu
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'austenite_time')); ?> menit
		</td>
	</tr>
	<tr>
		<td>
			Tempering 1
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_1_temperature')); ?> &#8451;
		</td>
		<td>
			Waktu
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_1_time')); ?> menit
		</td>
	</tr>
	<tr>
		<td>
			Tempering 2
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_2_temperature')); ?> &#8451;
		</td>
		<td>
			Waktu
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_2_time')); ?> menit
		</td>
	</tr>
	<tr>
		<td>
			Tempering 3
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_3_temperature')); ?> &#8451;
		</td>
		<td>
			Waktu
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'tempering_3_time')); ?> menit
		</td>
	</tr>
	<tr>
		<td>
			Quenching Hardening
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'hardeningString')); ?>
		</td>
		
		<td>
			Quenching Vacuum
		</td>
		<td>
			<?php echo CHtml::encode(CHtml::value($certificate, 'vacuumString')); ?>
		</td>
	</tr>             
        <?php endif; ?>
</table>
<br />
<?php elseif ((int)$certificate->workOrderHeader->saleOrder->processType->is_using_depth === 1): ?>
    <table style="border: 1px solid">
        <tr style="background-color: skyblue;">
            <td style="font-weight: bold; text-align: center; border-bottom: 1px solid; width: 33%">Descriptions</td>
            <td style="font-weight: bold; text-align: center; border-bottom: 1px solid; width: 33%">Standard</td>
            <td style="font-weight: bold; text-align: center; border-bottom: 1px solid; width: 33%">Result</td>
        </tr>
        <tr>
            <td style="text-align: center">Surface Hardness</td>
            <td style="text-align: center">
            <?php echo ($certificate->nitridingLot->surface_hardness_standard == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.surface_hardness_standard')); ?>
            </td>
            
            <td style="text-align: center">
            <?php echo ($certificate->nitridingLot->surface_hardness_result == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.surface_hardness_result')); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: center">Diffusion</td>
            <td style="text-align: center">
            <?php echo ($certificate->nitridingLot->diffusion_standard == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.diffusion_standard')); ?> mm 
            </td>            
            
            <td style="text-align: center">
            <?php echo ($certificate->nitridingLot->diffusion_result == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.diffusion_result')); ?> mm
            </td>
        </tr>
        <tr>
            <td style="text-align: center">Compound Layer</td>
            <td style="text-align: center">
            <?php echo (empty($certificate->nitridingLot->compound_layer_standard)) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.compound_layer_standard')); ?> micron
            </td>            
            
            <td style="text-align: center">
            <?php echo ($certificate->nitridingLot->compound_layer_result == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.compound_layer_result')); ?> micron
            </td>
        </tr>
        <tr>
            <td style="text-align: center">Case Depth</td>
            <td style="text-align: center">
            <?php echo ($certificate->nitridingLot->case_depth_standard == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.case_depth_standard')); ?> mm
            </td>            
            
            <td style="text-align: center">
            <?php echo ($certificate->nitridingLot->case_depth_result == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.case_depth_result')); ?> mm
            </td>
        </tr>
    </table>
<?php else: ?>
    <?php $processTypeId = (int)$certificate->workOrderHeader->saleOrder->process_type_id; ?>
    <table style="border: 1px solid">
        <tr style="background-color: skyblue">
            <th colspan="4" style="text-align: center">Actual Process</th>
        </tr>
        <tr>
            <td><?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.processType.name')); ?></td>
            <td style="text-align: center"><?php echo CHtml::value($certificate, 'process_temperature'); ?> &#8451;</td>
            <td style="text-align: center">Waktu</td>
            <td style="text-align: center"><?php echo CHtml::value($certificate, 'process_time'); ?></td>
        </tr>
        <?php if ($processTypeId == 8 || $processTypeId == 10 || $processTypeId == 7): ?>
            <tr>
                <td>Cooling 1</td>
                <td style="text-align: center"><?php echo CHtml::value($certificate, 'cooling_temperature_1'); ?> &#8451;</td>
                <td style="text-align: center">Waktu</td>
                <td style="text-align: center"><?php echo CHtml::value($certificate, 'cooling_time_1'); ?></td>
            </tr>
            <?php if ($processTypeId == 7): ?>
                <tr>
                    <td>Cooling 2</td>
                    <td style="text-align: center"><?php echo CHtml::value($certificate, 'cooling_temperature_2'); ?>  &#8451;</td>
                    <td style="text-align: center">Waktu</td>
                    <td style="text-align: center"><?php echo CHtml::value($certificate, 'cooling_time_2'); ?></td>
                </tr>
            <?php endif; ?>
        <?php endif; ?>
        <tr>
            <td>Slow Cooling</td>
            <td colspan="3">&nbsp;</td>
        </tr>
    </table>
<?php endif; ?>

<?php 
//$this->widget('zii.widgets.grid.CGridView', array(
//    'id' => 'certificate-inspection-grid',
//    'dataProvider' => $detailsDataProvider,
//    'htmlOptions' => array(
//        'margin' => '0px'
//    ),
//    'columns' => array(
//        'hardness',
//    ),
//)); 
?>

<br />

<div id="link">
    <?php echo CHtml::link('Create', array('workOrderList')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $certificate->id)); ?>
    <?php if ((int)$certificate->workOrderHeader->saleOrder->process_type_id !== 6): ?>
        <?php echo CHtml::link('Print', array('memo', 'id' => $certificate->id), array('target' => '_blank')); ?>
    <?php else: ?>
        <?php echo CHtml::link('Print', array('memoNitriding', 'id' => $certificate->id), array('target' => '_blank')); ?>
    <?php endif; ?>
</div>

