<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center">Nama Alias</th>
		<th style="width: 5%"></th>
	</tr>
	
	<?php foreach ($material->detailEquivalents as $i => $detailEquivalent): ?>
		<tr>
			<td style="text-align: center">
				<?php echo CHtml::activeTextField($detailEquivalent, "[$i]name", array('size' => 50, 'maxLength' => 60)); ?>
			</td>
			<td>
				<?php if ($detailEquivalent->isNewRecord): ?>
					<?php echo CHtml::button('Delete', array(
						'onclick'=>CHtml::ajax(array(
							'type'=>'POST',
							'url'=>CController::createUrl('ajaxHtmlRemoveEquivalent', array('id'=>$material->header->id, 'index'=>$i)),
							'update'=>'#equivalent_div',
						)),
					)); ?>
				<?php else: ?>
					<?php echo CHtml::activeDropDownList($detailEquivalent, "[$i]is_inactive", array(ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL)); ?>
				<?php endif; ?>
			</td>
		</tr>
	<?php endforeach; ?>
</table>
