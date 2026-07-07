<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 25% }
	.width1-4 { width: 15% }
	.width1-5 { width: 10% }
	.width1-6 { width: 10% }
	.width1-7 { width: 10% }
    
	.width2-1 { width: 15% }
	.width2-2 { width: 15% }
	.width2-3 { width: 10% }
	.width2-4 { width: 15% }
	.width2-5 { width: 15% }
	.width2-6 { width: 10% }
	.width2-7 { width: 10% }
	.width2-8 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Surat Jalan (Summary)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Pengiriman #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Customer</th>
        <th class="width1-4">SO #</th>
        <th class="width1-5">Customer SJ #</th>
        <th class="width1-6">Customer PO #</th>
        <th class="width1-7">Catatan</th>        
    </tr>	
    <tr id="header2">
        <td colspan="7">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Material</th>
                    <th class="width2-3">Proses HT</th>
                    <th class="width2-4">HRC</th>
                    <th class="width2-5">Certificate #</th>
                    <th class="width2-6">Berat (kg)</th>
                    <th class="width2-7">Quantity</th>
                    <th class="width2-8">Satuan</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php $totalQuantity = 0; $totalWeight = 0.00; ?>
    <?php foreach ($deliverySummary->dataProvider->data as $header): ?>
        <?php $quantity = CHtml::value($header, 'totalQuantity'); $weight = CHtml::value($header, 'totalWeight');  ?> 
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(DeliveryHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'orderTransactionHeader.customerIdBilling.company')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode($header->orderTransactionHeader->getCodeNumber(OrderTransactionHeader::CN_CONSTANT)); ?></td>          
            <td class="width1-5"><?php echo CHtml::encode(CHtml::value($header, 'orderTransactionHeader.orderReceiveHeader.customer_delivery_number')); ?></td>
            <td class="width1-6"><?php echo CHtml::encode(CHtml::value($header, 'orderTransactionHeader.reference_number')); ?></td>  
            <td class="width1-7" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="7">
                <table>  
                    <?php foreach ($header->deliveryDetails as $detail): ?>
						<?php if ($detail->is_inactive == 0): ?>
                            <tr>
                                <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.item_name')); ?></td>
                                <td class="width2-2"><?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.material_name')); ?></td>
                                <td class="width2-3"><?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.processType.name')); ?></td>
                                <td class="width2-4"><?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.material_hardness')); ?></td>
                                <td class="width2-5"><?php echo CHtml::encode($detail->certificateHeader->getCodeNumber(CertificateHeader::CN_CONSTANT)); ?></td>
                                <td class="width2-6" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?></td>
                                <td class="width2-7" style="text-align: center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
                                <td class="width2-8"><?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.unit.name')); ?></td>
                            </tr>
						<?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="5" style="text-align: right">Total</td>
                        <td style="border-top: 1px solid; text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $weight)); ?></td>
                        <td style="border-top: 1px solid; text-align: center; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $quantity)); ?></td>
                        <td>&nbsp;</td>
                    </tr>
                </table>
            </td>
        </tr>
        <?php $totalQuantity += $quantity; $totalWeight += $weight; ?>
    <?php endforeach; ?>
    <tr>
        <th colspan="5" style="text-align: right; border-top: 2px solid;">Total</th>
        <th class="width1-6" style="text-align: center; border-top: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalWeight)); ?></th>
        <th class="width1-7" style="text-align: center; border-top: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalQuantity)); ?></th>
    </tr>
</table>