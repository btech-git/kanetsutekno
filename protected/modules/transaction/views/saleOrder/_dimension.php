<table style="border: 1px solid">
	<tr style="background-color: skyblue" class="detailHeader">
		<th style="text-align: center">Dimensi</th>
		<th style="text-align: center">Quantity</th>
		<th style="width: 5%"></th>
	</tr>
	
	<?php foreach($saleOrder->details as $i=>$detail): ?>
		<tr style="background-color: azure" class="detailItem">
			<td style="text-align: center">
				<?php echo CHtml::activeTextField($detail, "[$i]measurement", array('size' => 50, 'maxLength' => 50));?>
				<?php echo CHtml::error($detail, 'measurement'); ?>
			</td>

			<td style="text-align: center">
				<?php echo CHtml::activeTextField($detail, "[$i]quantity");?>
				<?php echo CHtml::error($detail, 'quantity'); ?>
			</td>

			<td>
				<?php if ($detail->isNewRecord): ?>
					<?php echo CHtml::button('Delete', array(
						'onclick'=>CHtml::ajax(array(
							'type'=>'POST',
							'url'=>CController::createUrl('ajaxHtmlRemoveDetail', array('id'=>$saleOrder->header->id, 'index'=>$i)),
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
