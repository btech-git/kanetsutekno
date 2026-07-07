<table style="border: 1px solid">
	<tr style="background-color: skyblue">
        <th style="text-align: center; width: 15%">Perintah Kerja #</th>
		<th style="text-align: center; width: 15%">Tanggal</th>
		<th style="text-align: center">Customer</th>
		<th style="text-align: center; width: 15%">Proses</th>
		<th style="text-align: center; width: 10%">Quantity</th>
		<th style="text-align: center; width: 10%">Berat</th>
		<th style="text-align: center; width: 5%"></th>
	</tr>
	<?php foreach ($batchProcess->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td><!-- Delivery Header --> 
                <?php echo CHtml::activeHiddenField($detail, "[$i]work_order_header_id"); ?>
                <?php echo CHtml::activeHiddenField($detail, "[$i]material_id"); ?>
                <?php echo CHtml::activeHiddenField($detail, "[$i]process_type_id"); ?>
                <?php echo CHtml::encode($detail->workOrderHeader->getCodeNumber(WorkOrderHeader::CN_CONSTANT)); ?>
            </td>

            <td>
                <?php echo Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($detail, 'workOrderHeader.date'))); ?>
            </td>

            <td>
                <?php echo CHtml::encode(CHtml::value($detail, 'workOrderHeader.saleOrder.customer.company')); ?>
            </td>

            <td>
                <?php echo CHtml::encode(CHtml::value($detail, 'workOrderHeader.saleOrder.processType.name')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'workOrderHeader.saleOrder.totalQuantity'))); ?>
            </td>

            <td style="text-align: right"><!--Berat-->
                <?php echo CHtml::activeHiddenField($detail, "[$i]weight"); ?>
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?>
            </td>

            <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $batchProcess->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    )); ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
                <?php endif; ?>
            </td>
        </tr>
	<?php endforeach; ?>
	<tr style="background-color: aquamarine">
        <td colspan="5" style="text-align:right; font-weight: bold">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($batchProcess, 'totalWeight'))); ?>
        </td>
        <td></td>
    </tr>
</table>
