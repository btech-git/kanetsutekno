<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 10% }
	.width1-3 { width: 15% }
	.width1-4 { width: 15% }
	.width1-5 { width: 10% }
	.width1-6 { width: 10% }
	.width1-7 { width: 10% }
	.width1-8 { width: 15% }
    
	.width2-1 { width: 15% }
	.width2-2 { width: 10% }
	.width2-3 { width: 10% }
	.width2-4 { width: 10% }
	.width2-5 { width: 5% }
	.width2-6 { width: 5% }
	.width2-7 { width: 5% }
	.width2-8 { width: 5% }
	.width2-9 { width: 15% }
	.width2-10 { width: 5% }
	.width2-11 { width: 15% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Penjualan (Detail)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Penjualan #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Customer</th>
        <th class="width1-4">Salesman</th>
        <th class="width1-5">SJ #</th>  
        <th class="width1-6">PO #</th>  
        <th class="width1-7">F. Pajak#</th>  
        <th class="width1-8">Catatan</th>  
    </tr>	
    <tr id="header2">
        <td colspan="8">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Material</th>
                    <th class="width2-3">Proses HT</th>
                    <th class="width2-4">HRC</th>
                    <th class="width2-5">Type</th>
                    <th class="width2-6">Berat (kg)</th>
                    <th class="width2-7">Quantity</th>
                    <th class="width2-8">Satuan</th>
                    <th class="width2-9">Harga</th>
                    <th class="width2-10">Disc(%)</th>
                    <th class="width2-11">Total</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php $totalSales = 0.00; ?>
    <?php foreach ($orderTransactionSummary->dataProvider->data as $header): ?>
        <?php $grandTotal = CHtml::value($header, 'grand_total'); ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(SaleOrder::CN_CONSTANT)); ?></td>            
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'customerIdBilling.name')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'employeeIdSalesman.name')); ?></td>     
            <td class="width1-5"><?php echo CHtml::encode(CHtml::value($header, 'reference_number')); ?></td>  
            <td class="width1-6"><?php echo CHtml::encode(CHtml::value($header, 'customer_invoice')); ?></td>  
            <td class="width1-7"><?php echo CHtml::encode(CHtml::value($header, 'tax_invoice_number')); ?></td>  
            <td class="width1-8" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>         
        </tr>
        <tr class="items2">
            <td colspan="8">
                <table>  
                    <?php foreach ($header->orderTransactionDetails as $detail): ?>
						<?php if ($detail->is_inactive == 0): ?>
                            <tr>
                                <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.item_name')); ?></td>
                                <td class="width2-2"><?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.material_name')); ?></td>
                                <td class="width2-3"><?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.processType.name')); ?></td>
                                <td class="width2-4"><?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.material_hardness')); ?></td>
                                <td class="width2-5"><?php echo CHtml::encode(CHtml::value($detail, 'customerPricingType.pricingType.name')); ?></td>
                                <td class="width2-6" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?></td>
                                <td class="width2-7" style="text-align: center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
                                <td class="width2-8"><?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.unit.name')); ?></td>
                                <td class="width2-9" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'unit_price'))); ?></td>
                                <td class="width2-10" style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'discount')); ?></td>
                                <td class="width2-11" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?></td>
                            </tr>
						<?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="6" style="border-top: 1px solid; text-align: right">Total Qty</td>
                        <td style="border-top: 1px solid; text-align: center; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'totalQuantity'))); ?></td>
                        <td colspan="3" style="border-top: 1px solid; text-align: right">Sub Total</td>
                        <td style="border-top: 1px solid; text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'subTotal'))); ?></td>
                    </tr>
                    <tr>
                        <td colspan="10" style="text-align: right">Disc</td>
                        <td style="text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'discount'))); ?></td>
                    </tr>
                    <tr>
                        <td colspan="10" style="text-align: right">PPN 10%</td>
                        <td style="text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'calculatedTax'))); ?></td>
                    </tr>
                    <tr>
                        <td colspan="10" style="text-align: right">Grand Total</td>
                        <td style="text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $grandTotal)); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
        <?php $totalSales += $grandTotal; ?>
    <?php endforeach; ?>
    <tr>
        <td colspan="7" style="border-top: 1px solid; text-align: right">TOTAL PENJUALAN:</td>
        <td style="border-top: 1px solid; text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalSales)); ?></td>
    </tr>
</table>