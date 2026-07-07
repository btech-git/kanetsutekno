<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 20% }
	.width1-4 { width: 15% }
	.width1-5 { width: 10% }
    .width1-6 { width: 15% }
    .width1-7 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Total Berat Penjualan</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: center; border-bottom: 2px solid;">Tanggal</th>
        <th class="width1-2" style="text-align: center; border-bottom: 2px solid;">Penjualan #</th>
        <th class="width1-3" style="text-align: center; border-bottom: 2px solid;">Customer</th>
        <th class="width1-4" style="text-align: center; border-bottom: 2px solid;">Material</th>
        <th class="width1-5" style="text-align: center; border-bottom: 2px solid;">Hardness</th>
        <th class="width1-6" style="text-align: center; border-bottom: 2px solid;">Proses HT</th>
        <th class="width1-7" style="text-align: center; border-bottom: 2px solid;">Berat</th>
    </tr>	

    <?php $grandTotalWeight = 0; ?>
    <?php foreach ($saleWeightSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-2"><?php echo CHtml::encode($header->getCodeNumber(SaleOrder::CN_CONSTANT)); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'customer.company')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'materialEquivalent.material.name')); ?></td>
            <td class="width1-5"><?php echo CHtml::encode(CHtml::value($header, 'material_hardness')); ?></td>
            <td class="width1-6"><?php echo CHtml::encode(CHtml::value($header, 'processType.name')); ?></td>
            <td class="width1-7" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'totalWeight'))); ?></td>
        </tr>
        <?php $grandTotalWeight += $header->totalWeight; ?>
    <?php endforeach; ?>
		
    <tr>
        <th colspan="6" style="text-align: right; border-top: 2px solid;">Total</th>
        <th class="width1-7" style="text-align: right; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $grandTotalWeight)); ?>
        </th>
    </tr>
</table>