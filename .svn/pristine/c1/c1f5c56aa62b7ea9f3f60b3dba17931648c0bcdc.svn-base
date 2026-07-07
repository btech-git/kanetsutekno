<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 20% }
	.width1-3 { width: 40% }
	.width1-4 { width: 20% }
        

	.width2-1 { width: 25% }
	.width2-2 { width: 25% }
	.width2-3 { width: 25% }
	.width2-4 { width: 25% }
      

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Sale Order</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left">SO #</th>
        <th class="width1-2" style="text-align: left">Tanggal</th>
        <th class="width1-3" style="text-align: left">Customer</th>
        <th class="width1-4" style="text-align: left">Salesman</th>        

    </tr>	
    <tr id="header2">
        <td colspan="4">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Item</th>
                    <th class="width2-2" style="text-align: Center">Total Weight (KG)</th>
                    <th class="width2-3" style="text-align: right">Quantity</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($saleOrderSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(SaleOrder::CN_CONSTANT)); ?></td>            
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'customer.name')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'customer.employeeIdSalesman.name')); ?></td>            
        </tr>
        <tr class="items2">
            <td colspan="4">
                <table>  
                            <?php if ($header->is_inactive == 0): ?>
                                    <tr>
                                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($header, 'part_name_1')); ?></td>
                                            <td class="width2-2" style="text-align: Center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'quantity_1'))); ?></td>
                                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'weight_1'))); ?></td>
                                    </tr>
                                    
                                    <tr>
                                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($header, 'part_name_2')); ?></td>
                                            <td class="width2-2" style="text-align: Center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'quantity_2'))); ?></td>
                                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'weight_2'))); ?></td>
                                    </tr>
                                    
                                    <tr>
                                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($header, 'part_name_3')); ?></td>
                                            <td class="width2-2" style="text-align: Center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'quantity_3'))); ?></td>
                                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'weight_3'))); ?></td>
                                    </tr>
                                    
                                    <tr>
                                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($header, 'part_name_4')); ?></td>
                                            <td class="width2-2" style="text-align: Center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'quantity_4'))); ?></td>
                                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'weight_4'))); ?></td>
                                    </tr>
                                    
                                    <tr>
                                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($header, 'part_name_5')); ?></td>
                                            <td class="width2-2" style="text-align: Center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'quantity_5'))); ?></td>
                                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'weight_5'))); ?></td>
                                    </tr>
                                    
                                    <tr>
                                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($header, 'part_name_6')); ?></td>
                                            <td class="width2-2" style="text-align: Center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'quantity_6'))); ?></td>
                                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'weight_6'))); ?></td>
                                    </tr>
                                    
                                    <tr>
                                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($header, 'part_name_7')); ?></td>
                                            <td class="width2-2" style="text-align: Center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'quantity_7'))); ?></td>
                                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'weight_7'))); ?></td>
                                    </tr>

                            <?php endif; ?>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
</table>