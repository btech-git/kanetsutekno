<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 10% }
	.width1-2 { width: 10% }
	.width1-3 { width: 15% }
	.width1-4 { width: 10% }
	.width1-5 { width: 5% }
	.width1-6 { width: 10% }
	.width1-7 { width: 10% }
	.width1-8 { width: 10% }
	.width1-9 { width: 10% }
	.width1-10 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Penjualan (Summary)</div>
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
        <th class="width1-8">Total</th>   
        <th class="width1-9">Pelunasan</th>   
        <th class="width1-10">A/R</th>  
    </tr>	
    <tr id="header2">
        <td colspan="10">&nbsp;</td>
    </tr>
    <?php 
    $totalSales = 0.00; 
    $totalPaid = 0.00;
    $totalRemaining = 0.00;
    ?>
    <?php foreach ($orderTransactionSummary->dataProvider->data as $header): ?>
        <?php 
        $grandTotal = CHtml::value($header, 'grand_total'); 
        $totalPayment = CHtml::value($header, 'total_payment');
        $totalReceivable = CHtml::value($header, 'remaining');
        ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(SaleOrder::CN_CONSTANT)); ?></td>            
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'customerIdBilling.name')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'employeeIdSalesman.name')); ?></td>     
            <td class="width1-5"><?php echo CHtml::encode(CHtml::value($header, 'reference_number')); ?></td>  
            <td class="width1-6"><?php echo CHtml::encode(CHtml::value($header, 'customer_invoice')); ?></td>  
            <td class="width1-7"><?php echo CHtml::encode(CHtml::value($header, 'tax_invoice_number')); ?></td>  
            <td class="width1-8" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $grandTotal)); ?></td>  
            <td class="width1-9" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalPayment)); ?></td> 
            <td class="width1-10" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalReceivable)); ?></td>        
        </tr>
        <?php 
        $totalSales += $grandTotal;
        $totalPaid += $totalPayment;
        $totalRemaining += $totalReceivable;
        ?>
    <?php endforeach; ?>
    <tr>
        <td colspan="7" style="border-top: 1px solid">TOTAL:</td>
        <td class="width1-8" style="border-top: 1px solid; text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalSales)); ?></td>
        <td class="width1-9" style="border-top: 1px solid; text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalPaid)); ?></td>
        <td class="width1-10" style="border-top: 1px solid; text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalRemaining)); ?></td>
    </tr>
</table>