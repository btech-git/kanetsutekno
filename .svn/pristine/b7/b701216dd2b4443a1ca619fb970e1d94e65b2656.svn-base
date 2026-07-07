<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 13% }
	.width1-2 { width: 10% }
	.width1-3 { width: 13% }
	.width1-4 { width: 15% }
	.width1-5 { width: 10% }
	.width1-6 { width: 15% }
	.width1-7 { width: 13% }

	.width2-1 { width: 2s5% }
	.width2-2 { width: 15% }
	.width2-3 { width: 10% }
	.width2-4 { width: 10% }
    .width2-5 { width: 15% }
    .width2-6 { width: 10% }
    .width2-7 { width: 15% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Faktur Pembelian (Detail)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Invoice #</th>
        <th class="width1-2">Tanggal Faktur</th>
        <th class="width1-3">Faktur Supplier #</th>
        <th class="width1-4">Supplier</th>
        <th class="width1-5">Jatuh Tempo</th>
        <th class="width1-6">Supplier F Pajak</th>
        <th class="width1-7">Penerimaan #</th>
    </tr>	
    <tr id="header2">
        <td colspan="7">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Kategori</th>
                    <th class="width2-3">Jumlah</th>
                    <th class="width2-4">Satuan </th>
                    <th class="width2-5">Harga Satuan </th>
                    <th class="width2-6">Disc(%)</th>
                    <th class="width2-7">Total</th>

                </tr>
            </table>
        </td>
    </tr>
    <?php $grandTotal = 0.00;
    $grandTotalQuantity = 0; ?>
    <?php foreach ($purchaseInvoiceSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'supplier_invoice')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'supplier.company')); ?></td>
            <td class="width1-5"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->due_date))); ?></td>
            <td class="width1-6"><?php echo CHtml::encode(CHtml::value($header, 'tax_invoice_number')); ?></td>
            <td class="width1-7"><?php echo CHtml::encode($header->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT)); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="7">
                <table>  
                    <?php $subTotalQuantity = 0; ?>
                    <?php foreach ($header->purchaseInvoiceDetails as $detail): ?>
                        <?php if ($detail->is_inactive == 0): ?>
                            <tr>
                                <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseOrderDetail.product.name')); ?></td>
                                <td class="width2-2"><?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseOrderDetail.product.productCategory.name')); ?></td>
                                <td class="width2-3" style="text-align: center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'receiveDetail.quantity'))); ?></td>
                                <td class="width2-4"><?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseOrderDetail.product.unit.name')); ?></td>
                                <td class="width2-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'receiveDetail.purchaseOrderDetail.unit_price'))); ?></td>
                                <td class="width2-6" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'receiveDetail.purchaseOrderDetail.discount'))); ?></td> 
                                <td class="width2-7" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'total'))); ?></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="6" style="text-align: right;font-weight: bold;">Sub Total</td>
                        <td class="width2-7" style="text-align: right; border-top:1px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'subTotal'))); ?></td>
                    </tr>
                    <?php if ($header->is_tax): ?>
                        <tr>
                            <td colspan="6" style="text-align: right;font-weight: bold;">PPN 10%</td>
                            <td class="width2-7" style="text-align: right;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'calculatedTax'))); ?></td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <td colspan="6" style="text-align: right;font-weight: bold;">Grand Total</td>
                        <td class="width2-7" style="text-align: right;border-top:1px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'grandTotal'))); ?></td>
                    </tr>
                                   
                </table>
            </td>
        </tr>
        <?php $grandTotal += $header->grandTotal; ?>
    <?php endforeach; ?>
    <tr>
        <th colspan="6" style="text-align: right; font-weight: bold;">TOTAL INVOICE</th>
        <th class="width1-7" style="text-align: right;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></th>
    </tr>
</table>