<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 25% }
    .width1-4 { width: 15% }
    .width1-5 { width: 30% }
    
	.width2-1 { width: 15% }
	.width2-2 { width: 15% }
	.width2-3 { width: 15% }
	.width2-4 { width: 15% }
	.width2-5 { width: 5% }
	.width2-6 { width: 15% }
	.width2-7 { width: 20% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Pembayaran Penjualan (Detail)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Pembayaran #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Customer</th>
        <th class="width1-4">Jenis Pembayaran</th>
        <th class="width1-5">Catatan</th>
    </tr>	
    <tr id="header2">
        <td colspan="5">
            <table>
                <tr>
                    <th class="width2-1">Invoice #</th>
                    <th class="width2-2">Tanggal</th>
                    <th class="width2-3">Akun</th>
                    <th class="width2-4">Total Invoice</th>
                    <th class="width2-5">PPh 23</th>
                    <th class="width2-6">Jumlah Bayar</th>
                    <th class="width2-7">Memo</th>
                </tr>
            </table>
        </td>
    </tr>
   
    <?php 
    $grandTotalInvoice = 0.00;
    $grandTotalPayment = 0; 
    ?>
    <?php foreach ($salePaymentSummary->dataProvider->data as $header): ?>
        <?php 
        $totalInvoice = CHtml::value($header, 'totalInvoice'); 
        $totalPayment = CHtml::value($header, 'totalAmount'); 
        ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(SalePaymentHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'customer.company')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'paymentType.name')); ?></td>
            <td class="width1-5"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="5">
                <table>  
                    <?php foreach ($header->salePaymentDetails as $detail): ?>
						<?php if ($detail->is_inactive == 0): ?>
                            <tr>
                                <td class="width2-1"><?php echo CHtml::encode($detail->orderTransactionHeader->getCodeNumber(OrderTransactionHeader::CN_CONSTANT)); ?></td>
                                <td class="width2-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($detail, "orderTransactionHeader.date"))); ?></td>
                                <td class="width2-3"><?php echo CHtml::encode(CHtml::value($detail, 'account.name')); ?></td>
                                <td class="width2-4" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'orderTransactionHeader.grand_total'))); ?></td>
                                <td class="width2-5" style="text-align: center"><?php echo ($detail->is_tax_income == 0) ? "0%" : "2%"; ?></td>
                                <td class="width2-6" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'amount'))); ?></td>
                                <td class="width2-7"><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
                            </tr>
						<?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" style="text-align: right">Total</td>
                        <td style="border-top: 1px solid; text-align: right; font-weight: bold">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalInvoice)); ?>
                        </td>
                        <td>&nbsp;</td>
                        <td style="border-top: 1px solid; text-align: right; font-weight: bold">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalPayment)); ?>
                        </td>
                        <td>&nbsp;</td>
                    </tr>
                </table>
            </td>
        </tr>
        <?php 
        $grandTotalInvoice += $totalInvoice;
        $grandTotalPayment += $totalPayment; 
        ?>
    <?php endforeach; ?>
    <tr>
        <td colspan="3" style="text-align: right;border-top: 2px solid;font-weight: bold;">Total</td>
        <td class="width1-5" style="text-align: right;border-top: 2px solid;font-weight: bold;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $grandTotalInvoice)); ?>
        </td>
        <td class="width1-6" style="text-align: right;border-top: 2px solid;font-weight: bold;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $grandTotalPayment)); ?>
        </td> 
    </tr>    
</table>