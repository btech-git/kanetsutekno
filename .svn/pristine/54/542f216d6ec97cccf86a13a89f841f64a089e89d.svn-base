<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
	.width1-4 { width: 20% }
	.width1-5 { width: 10% }
	.width1-6 { width: 25% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Penerimaan Barang Supplier (Summary)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="border-bottom: 2px solid;">Penerimaan #</th>
        <th class="width1-2" style="border-bottom: 2px solid;">Tanggal</th>
        <th class="width1-3" style="border-bottom: 2px solid;">PO #</th>
        <th class="width1-4" style="border-bottom: 2px solid;">Supplier</th>
        <th class="width1-5" style="border-bottom: 2px solid;">Quantity</th>
        <th class="width1-6" style="border-bottom: 2px solid;">Catatan</th>
    </tr>	

    <?php $totalQuantity = 0;?>
    <?php foreach ($receiveSummary->dataProvider->data as $header): ?>
        <?php $quantity = CHtml::value($header, 'subTotalQuantity'); ?> 
    
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(ReceiveHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode($header->purchaseOrderHeader->getCodeNumber(PurchaseOrderHeader::CN_CONSTANT)); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'purchaseOrderHeader.supplier.company')); ?></td>
            <td class="width1-5" style="text-align: center">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $quantity)); ?>
            </td>
            <td class="width1-6"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <?php $totalQuantity += $quantity; ?>
    <?php endforeach; ?>
		
    <tr>
        <th colspan="4" style="text-align: right; border-top: 2px solid;">Total</th>
        <th class="width1-5" style="text-align: center; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalQuantity)); ?>
        </th>
        <th style="border-top: 2px solid;">&nbsp;</th>
    </tr>
</table>