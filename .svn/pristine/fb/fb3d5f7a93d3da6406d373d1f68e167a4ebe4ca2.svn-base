<table style="border: 1px solid">
	<tr style="background-color: yellowgreen">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width:10%">Material</th>
        <th style="text-align: center; width:10%">Proses HT</th>
        <th style="text-align: center; width:10%">HRC</th>
        <th style="text-align: center; width:10%">Pricing Type</th>
        <th style="text-align: center; width:10%">Berat(kg)</th>
        <th style="text-align: center; width:5%">Qty</th>
        <th style="text-align: center; width:5%">Satuan</th>    
        <th style="text-align: center; width:10%">Harga</th>
        <th style="text-align: center; width:5%">Disc(%)</th>
        <th style="text-align: center; width:10%">Total</th> 
	</tr>
	<?php foreach ($saleInvoice->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]delivery_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'deliveryDetail.orderTransactionDetail.orderReceiveDetail.item_name')); ?>
            </td>
            
            <td>
                <?php echo CHtml::encode(CHtml::value($detail, 'deliveryDetail.orderTransactionDetail.orderReceiveDetail.materialEquivalent.material.name')); ?>
            </td>
            
            <td>
                <?php echo CHtml::encode(CHtml::value($detail, 'deliveryDetail.orderTransactionDetail.orderReceiveDetail.processType.name')); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'deliveryDetail.orderTransactionDetail.orderReceiveDetail.material_hardness')); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::activeHiddenField($detail, "[$i]customer_pricing_type_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'customerPricingType.pricingType.name')); ?>
            </td>
            
            <td style="text-align: right">
                <?php echo CHtml::activeHiddenField($detail, "[$i]weight"); ?>
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::activeHiddenField($detail, "[$i]quantity"); ?>
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?>
            </td>
                 
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'deliveryDetail.orderTransactionDetail.orderReceiveDetail.unit.name')); ?>
            </td>
            
            <td style="text-align:right;">
                <?php echo CHtml::activeHiddenField($detail, "[$i]unit_price"); ?>
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'unit_price'))); ?>
            </td>
            <td style="text-align:right;">
                <?php echo CHtml::activeHiddenField($detail, "[$i]discount"); ?>
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'discount'))); ?>
            </td>
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
            </td>    
        </tr>
	<?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td colspan="10" style="text-align:right">Sub Total</td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleInvoice, 'subTotal'))); ?>
        </td>
    </tr>           
    <tr style="background-color: aquamarine">
        <td colspan="10" style="text-align:right">
            Discount
        </td>
        <td style="text-align: right">
            <?php echo CHtml::activeHiddenField($saleInvoice->header, 'discount'); ?>
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleInvoice->header, 'discount'))); ?>
        </td>
    </tr>           
    <!--Tax-->
    <tr id="tax_tr" style="background-color: aquamarine">
        <td colspan="10" style="text-align:right">
            <?php echo CHtml::activeHiddenField($saleInvoice->header, 'is_tax'); ?>
            PPN <?php echo ($saleInvoice->taxPercentage); ?>%
        </td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleInvoice, 'calculatedTax'))); ?>
        </td>
    </tr>

    <tr style="background-color: aquamarine">
        <td colspan="10" style="font-weight: bold; text-align:right">Ongkos Kirim:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::activeTextField($saleInvoice->header, 'shipping_fee', array(
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonGrandTotal', array(
                        'id' => $saleInvoice->header->id, 
                    )),
                    'success' => 'function(data) {
                        $("#grandTotal").html(data.grandTotal);
                    }',
                )),
            )); ?>
        </td>
    </tr>  
    <tr style="background-color: aquamarine">
        <td colspan="10" style="font-weight: bold; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="grandTotal">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleInvoice, 'grandTotal'))); ?>
                </span>
        </td>
    </tr>     
</table>