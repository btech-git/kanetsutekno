<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 15%">Item</th>
        <th style="text-align: center">Item Description</th>
        <th style="text-align: center; width: 15%">HRC</th>
        <th style="text-align: center; width: 15%">Total Weight (Kg)</th>
        <th style="text-align: center; width: 15%">Quantity</th>
    </tr>

	<tr style="background-color: azure">
		<td style="text-align: center">
			<?php echo CHtml::encode(CHtml::value($certificate->header, 'workOrderHeader.saleOrder.delivery_number_reference')); ?>
		</td>
		
		<td style="text-align: center">
			<?php echo CHtml::encode(CHtml::value($certificate->header, 'workOrderHeader.saleOrder.materialEquivalent.material.name')); ?>
		</td>

		<td style="text-align: center">
			<?php echo CHtml::encode(CHtml::value($certificate->header, 'workOrderHeader.saleOrder.material_hardness')); ?>
		</td>

		<td style="text-align: center">
			<?php echo CHtml::encode(CHtml::value($certificate->header, 'workOrderHeader.saleOrder.totalWeight')); ?>
		</td>

		<td style="text-align: center">
			<?php echo CHtml::encode(CHtml::value($certificate->header, 'workOrderHeader.saleOrder.totalQuantity')); ?>
		</td>
	</tr>
</table>
<?php if ((int)$certificate->header->workOrderHeader->saleOrder->processType->is_using_depth === 0): ?>
    <table style="border: 1px solid">
        <tr>
            <td colspan="4" style="background-color: skyblue; font-weight: bold; text-align: center">
                ACTUAL PROCESS
            </td>
        </tr>
    <?php if ((int)$certificate->header->workOrderHeader->saleOrder->process_type_id == 4):?>
        <tr>
            <td>Diffusion</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'diffusion_temperature'); ?> &#8451;
            </td>
            <td>Waktu</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'diffusion_time'); ?> menit
            </td>
        </tr>
        <tr>
            <td>Austenisasi</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'austenite_temperature'); ?> &#8451;
            </td>
            <td>Waktu</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'austenite_time'); ?> menit
            </td>
        </tr>
        <tr>
            <td>Tempering 1</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_1_temperature'); ?> &#8451;
            </td>
            <td>Waktu</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_1_time'); ?> menit
            </td>
        </tr>
        <tr>
            <td>Tempering 2</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_2_temperature'); ?> &#8451;
            </td>
            <td>Waktu</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_2_time'); ?> menit
            </td>
        </tr>
        <tr>
            <td>Tempering 3</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_3_temperature'); ?> &#8451;
            </td>
            <td>Waktu</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_3_time'); ?> menit
            </td>
        </tr>
        <tr>
            <td>Quenching Hardening</td>
            <td>
                <?php echo CHtml::activeDropDownList($certificate->header, 'quenching_hardening', array(CertificateHeader::AIR_QUENCH =>  CertificateHeader::AIR_QUENCH_LITERAL, CertificateHeader::OIL_QUENCH => CertificateHeader::OIL_QUENCH_LITERAL), array('empty' => '-- Pilih --')); ?>
            </td>

            <td>Quenching Vacuum</td>
            <td>
                <?php echo CHtml::activeDropDownList($certificate->header, 'quenching_vacuum', array(CertificateHeader::GAS_QUENCH =>  CertificateHeader::GAS_QUENCH_LITERAL), array('empty' => '-- Pilih --')); ?>
            </td>
        </tr>        
    <?php else: ?>
        <tr>
            <td>PreHeat 1</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'preheat_1_temperature'); ?>
                <?php //echo CHtml::encode(CHtml::value($certificate->header, 'preheat_1_temperature')); ?> &#8451;
            </td>
            <td>Waktu</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'preheat_1_time'); ?>
                <?php //echo CHtml::encode(CHtml::value($certificate->header, 'preheat_1_time')); ?> menit
            </td>
        </tr>
        <tr>
            <td>PreHeat 2</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'preheat_2_temperature'); ?>
                <?php //echo CHtml::encode(CHtml::value($certificate->header, 'preheat_2_temperature')); ?> &#8451;
            </td>
            <td>Waktu</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'preheat_2_time'); ?>
                <?php //echo CHtml::encode(CHtml::value($certificate->header, 'preheat_2_time')); ?> menit
            </td>
        </tr>
        <tr>
            <td>Austenisasi</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'austenite_temperature'); ?>
                <?php //echo CHtml::encode(CHtml::value($certificate->header, 'austenite_temperature')); ?> &#8451;
            </td>
            <td>Waktu</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'austenite_time'); ?>
                <?php //echo CHtml::encode(CHtml::value($certificate->header, 'austenite_time')); ?> menit
            </td>
        </tr>
        <tr>
            <td>Tempering 1</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_1_temperature'); ?>
                <?php //echo CHtml::encode(CHtml::value($certificate->header, 'tempering_1_temperature')); ?> &#8451;
            </td>
            <td>Waktu</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_1_time'); ?>
                <?php //echo CHtml::encode(CHtml::value($certificate->header, 'tempering_1_time')); ?> menit
            </td>
        </tr>
        <tr>
            <td>Tempering 2</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_2_temperature'); ?>
                <?php //echo CHtml::encode(CHtml::value($certificate->header, 'tempering_2_temperature')); ?> &#8451;
            </td>
            <td>Waktu</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_2_time'); ?>
                <?php //echo CHtml::encode(CHtml::value($certificate->header, 'tempering_2_time')); ?> menit
            </td>
        </tr>
        <tr>
            <td>Tempering 3</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_3_temperature'); ?> &#8451;
            </td>
            <td>Waktu</td>
            <td>
                <?php echo CHtml::activeTextField($certificate->header, 'tempering_3_time'); ?> menit
            </td>
        </tr>
        <tr>
            <td>Quenching Hardening</td>
            <td>
                <?php echo CHtml::activeDropDownList($certificate->header, 'quenching_hardening', array(CertificateHeader::AIR_QUENCH =>  CertificateHeader::AIR_QUENCH_LITERAL, CertificateHeader::OIL_QUENCH => CertificateHeader::OIL_QUENCH_LITERAL), array('empty' => '-- Pilih --')); ?>
            </td>

            <td>Quenching Vacuum</td>
            <td>
                <?php echo CHtml::activeDropDownList($certificate->header, 'quenching_vacuum', array(CertificateHeader::GAS_QUENCH =>  CertificateHeader::GAS_QUENCH_LITERAL), array('empty' => '-- Pilih --')); ?>
            </td>
        </tr>        
        <?php endif; ?>
    </table>
<?php elseif ((int)$certificate->header->workOrderHeader->saleOrder->processType->is_using_depth === 1): ?>
    <table style="background-color: azure; border: 1px solid">
        <tr style="background-color: skyblue">
            <td style="font-weight: bold; text-align: center; border-bottom: 1px solid; width: 33%">Descriptions</td>
            <td style="font-weight: bold; text-align: center; border-bottom: 1px solid; width: 33%">Standard</td>
            <td style="font-weight: bold; text-align: center; border-bottom: 1px solid; width: 33%">Result</td>
        </tr>
        <tr>
            <td style="text-align: center">Surface Hardness</td>
            <td style="text-align: center">
                <?php echo CHtml::openTag('span', array('id' => 'surface_hardness_standard')); ?>
                    <?php echo CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.surface_hardness_standard')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::openTag('span', array('id' => 'surface_hardness_result')); ?>
                    <?php echo CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.surface_hardness_result')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: center">Diffusion</td>
            <td style="text-align: center">
                <?php echo CHtml::openTag('span', array('id' => 'diffusion_standard')); ?>
                    <?php echo CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.diffusion_standard')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </td>            
            
            <td style="text-align: center">
                <?php echo CHtml::openTag('span', array('id' => 'diffusion_result')); ?>
                    <?php echo CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.diffusion_result')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: center">Compound Layer</td>
            <td style="text-align: center">
                <?php echo CHtml::openTag('span', array('id' => 'compound_layer_standard')); ?>
                    <?php echo CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.compound_layer_standard')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </td>            
            
            <td style="text-align: center">
                <?php echo CHtml::openTag('span', array('id' => 'compound_layer_result')); ?>
                    <?php echo CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.compound_layer_result')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: center">Case Depth</td>
            <td style="text-align: center">
                <?php echo CHtml::openTag('span', array('id' => 'case_depth_standard')); ?>
                    <?php echo CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.case_depth_standard')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </td>            
            
            <td style="text-align: center">
                <?php echo CHtml::openTag('span', array('id' => 'case_depth_result')); ?>
                    <?php echo CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.case_depth_result')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </td>
        </tr>
    </table>
<?php else: ?>
    <table style="border: 1px solid">
        <?php $processTypeId = $certificate->header->workOrderHeader->saleOrder->process_type_id; ?>
        <tr style="background-color: skyblue">
            <th colspan="4" style="text-align: center">Actual Process</th>
        </tr>
        <tr>
            <td><?php echo CHtml::encode(CHtml::value($certificate->header, 'workOrderHeader.saleOrder.processType.name')); ?></td>
            <td style="text-align: center"><?php echo CHtml::activeTextField($certificate->header, 'process_temperature'); ?> &#8451;</td>
            <td style="text-align: center">Waktu</td>
            <td style="text-align: center"><?php echo CHtml::activeTextField($certificate->header, 'process_time'); ?></td>
        </tr>
        <?php if ((int)$processTypeId == 10 || (int)$processTypeId == 8 || (int)$processTypeId == 7): ?>
            <tr>
                <td>Cooling 1</td>
                <td style="text-align: center"><?php echo CHtml::activeTextField($certificate->header, 'cooling_temperature_1'); ?> &#8451;</td>
                <td style="text-align: center">Waktu</td>
                <td style="text-align: center"><?php echo CHtml::activeTextField($certificate->header, 'cooling_time_1'); ?></td>
            </tr>
            <?php if ((int)$processTypeId == 7): ?>
                <tr>
                    <td>Cooling 2</td>
                    <td style="text-align: center"><?php echo CHtml::activeTextField($certificate->header, 'cooling_temperature_2'); ?>  &#8451;</td>
                    <td style="text-align: center">Waktu</td>
                    <td style="text-align: center"><?php echo CHtml::activeTextField($certificate->header, 'cooling_time_2'); ?></td>
                </tr>
            <?php endif; ?>
        <?php endif; ?>
        <tr>
            <td>Slow Cooling</td>
            <td colspan="3">&nbsp;</td>
        </tr>
    </table>
<?php endif; ?>
