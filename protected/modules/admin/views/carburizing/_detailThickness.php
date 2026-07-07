<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center">Ketebalan</th>
		<th style="text-align: center">Diffusion</th>
<!--		<th style="text-align: center">Preheat 850</th>-->
		<th style="text-align: center">Austenisasi</th>
		<th style="text-align: center">Quenching Hardening</th>
		<th style="text-align: center">Quenching Vacuum</th>
		<th style="text-align: center">Tempering 1</th>
		<th style="text-align: center">Tempering 2</th>
		<th style="width: 5%"></th>
	</tr>
	
	<?php foreach ($material->detailThicknesses as $i => $detailThickness): ?>
		<tr>
			<td>
				<?php echo CHtml::activeTextField($detailThickness, "[$i]thickness", array('size' => 10, 'maxLength' => 60)); ?>
			</td>
			<td>
				<?php echo CHtml::activeTextField($detailThickness, "[$i]diffusion", array('size' => 10, 'maxLength' => 60)); ?>
			</td>
<!--			<td>
				<?php  //echo CHtml::activeTextField($detailThickness, "[$i]preheat_850", array('size' => 10, 'maxLength' => 60)); ?>
			</td>-->
			<td>
				<?php echo CHtml::activeTextField($detailThickness, "[$i]austenite", array('size' => 10, 'maxLength' => 60)); ?>
			</td>
			<td>
				<?php echo CHtml::activeDropDownList($detailThickness, "[$i]quenching_hardening", array(MaterialThickness::AIR_QUENCH =>  MaterialThickness::AIR_QUENCH_LITERAL, MaterialThickness::OIL_QUENCH => MaterialThickness::OIL_QUENCH_LITERAL), array('empty' => '-- Pilih --')); ?>
			</td>
			<td>
				<?php echo CHtml::activeDropDownList($detailThickness, "[$i]quenching_vacuum", array(MaterialThickness::GAS_QUENCH =>  MaterialThickness::GAS_QUENCH_LITERAL), array('empty' => '-- Pilih --')); ?>
			</td>
			<td>
				<?php echo CHtml::activeTextField($detailThickness, "[$i]tempering_1", array('size' => 10, 'maxLength' => 60)); ?>
			</td>
			<td>
				<?php echo CHtml::activeTextField($detailThickness, "[$i]tempering_2", array('size' => 10, 'maxLength' => 60)); ?>
			</td>
			<td>
				<?php if ($detailThickness->isNewRecord): ?>
					<?php echo CHtml::button('Delete', array(
						'onclick'=>CHtml::ajax(array(
							'type'=>'POST',
							'url'=>CController::createUrl('ajaxHtmlRemoveThickness', array('id'=>$material->header->id, 'index'=>$i)),
							'update'=>'#thickness_div',
						)),
					)); ?>
				<?php else: ?>
					<?php echo CHtml::activeDropDownList($detailThickness, "[$i]is_inactive", array(ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL)); ?>
				<?php endif; ?>
			</td>
		</tr>
	<?php endforeach; ?>
</table>
