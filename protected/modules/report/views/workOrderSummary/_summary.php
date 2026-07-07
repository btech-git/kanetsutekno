<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 20% }
	.width1-3 { width: 40% }
	.width1-4 { width: 20% }
        

	.width2-1 { width: 17% }
	.width2-2 { width: 17% }
	.width2-3 { width: 17% }
	.width2-4 { width: 17% }
	.width2-5 { width: 17% }
	.width2-6 { width: 15% }
      

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Work Order</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left">SPK #</th>
        <th class="width1-2" style="text-align: left">Tanggal</th>
        <th class="width1-3" style="text-align: left">Tanggal Finish</th>
        <th class="width1-4" style="text-align: left">Customer</th>        

    </tr>	
    <tr id="header2">
        <td colspan="4">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Item</th>
                    <th class="width2-2" style="text-align: right">Item Description</th>
                    <th class="width2-3" style="text-align: right">HRC</th>
                    <th class="width2-4" style="text-align: right">Tebal</th>
                    <th class="width2-5" style="text-align: right">Total Weight (KG)</th>
                    <th class="width2-6" style="text-align: right">Quantity</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($workOrderSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(WorkOrderHeader::CN_CONSTANT)); ?></td>            
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date_finish))); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'saleOrder.customer.name')); ?></td>            
        </tr>
        <tr class="items2">
            <td colspan="4">
                <table>  
                            <?php if ($header->is_inactive == 0): ?>
                                    <tr>
                                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($header, 'saleOrder.delivery_number_reference')); ?></td>
                                            <td class="width2-2"><?php echo CHtml::encode(CHtml::value($header, 'saleOrder.materialEquivalent.material.name')); ?></td>
                                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'saleOrder.material_hardness')); ?></td>
                                            <td class="width2-4" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'saleOrder.materialThickness.thickness')); ?></td>
                                            <td class="width2-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'saleOrder.weight_1'))); ?></td>
                                            <td class="width2-6" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'saleOrder.quantity_1'))); ?></td>
                                    </tr>
                            <?php endif; ?>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
</table>