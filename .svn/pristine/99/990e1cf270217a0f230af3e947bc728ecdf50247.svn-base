<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center">Hardness</th>
		<th style="width: 5%"></th>
	</tr>
	
	<?php foreach($certificate->details as $i=>$detail): ?>
		<tr class="detailItem">
			<td style="text-align: center">
				<?php echo CHtml::activeTextField($detail, "[$i]hardness", array('size' => 50, 'maxLength' => 50));?>
				<?php echo CHtml::error($detail, 'hardness'); ?>
			</td>

			<td>
				<?php if ($detail->isNewRecord): ?>
					<?php echo CHtml::button('Delete', array(
						'onclick'=>CHtml::ajax(array(
							'type'=>'POST',
							'url'=>CController::createUrl('ajaxHtmlRemoveDetail', array('id'=>$certificate->header->id, 'index'=>$i)),
							'update'=>'#detail_div',
						)),
					)); ?>
				<?php else: ?>
					<?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
				<?php endif; ?>
			</td>
		</tr>
	<?php endforeach;?>
</table>
