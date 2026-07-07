<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 13% }
	.width1-2 { width: 10% }
	.width1-3 { width: 13% }
	.width1-4 { width: 15% }
	.width1-5 { width: 10% }
	.width1-6 { width: 15% }
	.width1-7 { width: 13% }
	.width1-8 { width: 15% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Faktur Pembelian (Summary)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="border-bottom: 2px solid;">Invoice #</th>
        <th class="width1-2" style="border-bottom: 2px solid;">Tanggal Faktur</th>
        <th class="width1-3" style="border-bottom: 2px solid;">Faktur Supplier #</th>
        <th class="width1-4" style="border-bottom: 2px solid;">Supplier</th>
        <th class="width1-5" style="border-bottom: 2px solid;">Jatuh Tempo</th>
        <th class="width1-6" style="border-bottom: 2px solid;">Supplier F Pajak</th>
        <th class="width1-7" style="border-bottom: 2px solid;">Penerimaan #</th>
        <th class="width1-8" style="border-bottom: 2px solid;">Grand Total</th>
    </tr>	
    <?php $totalSales = 0; ?>
    <?php foreach ($purchaseInvoiceSummary->dataProvider->data as $header): ?>
        <?php $grandTotal = CHtml::value($header, 'grand_total'); ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'supplier_invoice')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'supplier.company')); ?></td>
            <td class="width1-5"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->due_date))); ?></td>
            <td class="width1-6"><?php echo CHtml::encode(CHtml::value($header, 'tax_invoice_number')); ?></td>
            <td class="width1-7"><?php echo CHtml::encode($header->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT)); ?></td>
            <td class="width1-8" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></td>
        </tr>
        <?php $totalSales += $grandTotal; ?>
    <?php endforeach; ?>

    <tr>
        <th colspan="7" style="text-align: right; border-top: 2px solid;">Total</th>
        <th class="width1-8" style="text-align: right; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalSales)); ?>
        </th>
    </tr>
</table>