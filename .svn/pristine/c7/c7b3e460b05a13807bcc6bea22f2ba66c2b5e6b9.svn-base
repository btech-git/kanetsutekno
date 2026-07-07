<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center">Hardness</th>
		<th style="text-align: center">Tempering 1</th>
		<th style="text-align: center">Tempering 2</th>
		<th style="width: 5%"></th>
	</tr>
	
	<?php foreach ($material->detailHardnesses as $i => $detailHardness): ?>
		<tr>
			<td style="text-align: center">
				<?php echo CHtml::activeTextField($detailHardness, "[$i]hardness", array('size' => 50, 'maxLength' => 60)); ?>
			</td>
			<td style="text-align: center">
				<?php echo CHtml::activeTextField($detailHardness, "[$i]tempering_1"); ?>
			</td>
			<td style="text-align: center">
				<?php echo CHtml::activeTextField($detailHardness, "[$i]tempering_2"); ?>
			</td>
			<td>
				<?php if ($detailHardness->isNewRecord): ?>
					<?php echo CHtml::button('Delete', array(
						'onclick'=>CHtml::ajax(array(
							'type'=>'POST',
							'url'=>CController::createUrl('ajaxHtmlRemoveHardness', array('id'=>$material->header->id, 'index'=>$i)),
							'update'=>'#hardness_div',
						)),
					)); ?>
				<?php else: ?>
					<?php echo CHtml::activeDropDownList($detailHardness, "[$i]is_inactive", array(ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL)); ?>
				<?php endif; ?>
			</td>
		</tr>
	<?php endforeach; ?>
</table>
