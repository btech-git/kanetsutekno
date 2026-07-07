<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
	.width1-4 { width: 20% }
	.width1-5 { width: 35% }
    
	.width2-1 { width: 35% }
	.width2-2 { width: 35% }
	.width2-3 { width: 10% }
	.width2-4 { width: 10% }
	.width2-5 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Penerimaan Barang Supplier (Detail)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Penerimaan #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">PO #</th>
        <th class="width1-4">Supplier</th>
        <th class="width1-5">Catatan</th>
    </tr>	
    <tr id="header2">
        <td colspan="5">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Deskripsi</th>
                    <th class="width2-3">Jumlah Order</th>
                    <th class="width2-4">Quantity Terima</th>
                    <th class="width2-5">Satuan</th>
                </tr>
            </table>
        </td>
    </tr>

    <?php $totalQuantity = 0;?>
    <?php foreach ($receiveSummary->dataProvider->data as $header): ?>
        <?php $quantity = CHtml::value($header, 'subTotalQuantity'); ?> 
    
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(ReceiveHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode($header->purchaseOrderHeader->getCodeNumber(PurchaseOrderHeader::CN_CONSTANT)); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'purchaseOrderHeader.supplier.company')); ?></td>
            <td class="width1-5"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="5">
                <table>  
                    <?php foreach ($header->receiveDetails as $detail): ?>
						<?php if ($detail->is_inactive == 0): ?>
                            <tr>
                                <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'purchaseOrderDetail.product.name')); ?></td>
                                <td class="width2-2"><?php echo CHtml::encode(CHtml::value($detail, 'purchaseOrderDetail.product_decription')); ?></td>
                                <td class="width2-3" style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'purchaseOrderDetail.quantity')); ?></td>
                                <td class="width2-4" style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'quantity')); ?></td>
                                <td class="width2-5"><?php echo CHtml::encode(CHtml::value($detail, 'purchaseOrderDetail.product.unit.name')); ?></td>
                            </tr>
						<?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" style="border-top: 1px solid; text-align: right">Total Qty</td>
                        <td style="border-top: 1px solid; text-align: center; font-weight: bold">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $quantity)); ?>
                        </td>
                        <td style="border-top: 1px solid">&nbsp;</td>
                    </tr>
                </table>
            </td>
        </tr>
        <?php $totalQuantity += $quantity; ?>
    <?php endforeach; ?>
		
    <tr>
        <th colspan="4" style="text-align: right; border-top: 2px solid;">Grand Total</th>
        <th class="width1-5" style="text-align: center; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalQuantity)); ?>
        </th>
    </tr>
</table>