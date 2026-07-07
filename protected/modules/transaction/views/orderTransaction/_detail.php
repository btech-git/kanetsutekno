<table style="border: 1px solid">
    <tr style="background-color: skyblue">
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

    <?php foreach ($orderTransaction->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]order_receive_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.item_name')); ?>
            </td>
            
            <td>
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.material_name')); ?>
            </td>
            
            <td>
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.processType.name')); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.material_hardness')); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::activeDropDownList($detail, "[$i]customer_pricing_type_id", CHtml::listData(CustomerPricingType::model()->findAllByAttributes(array(
                    'customer_id' => $orderTransaction->header->customer_id_billing
                )), 'id', 'processTypeName'), array(
                    'empty' => '-- Pilih --',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonSaleProcessType', array(
                            'id' => $orderTransaction->header->id, 
                            'index' => $i,
                            'mode' => 1,
                        )),
                        'success' => 'function(data) {
							$("#unit_price_' . $i . '").html(data.unit_price);
                            $("#' . CHtml::activeId($detail, "[$i]unit_price") . '").val(data.unit_price);
							$("#' . CHtml::activeId($detail, "[$i]discount") . '").val(data.discount);
							$("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#tax_value").html(data.taxValue);
                            $("#grand_total").html(data.grandTotal);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'customer_pricing_type_id'); ?>
            </td>
            
            <td style="text-align: right">
                <?php echo CHtml::activeHiddenField($detail, "[$i]weight"); ?>
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?>
                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::activeHiddenField($detail, "[$i]quantity"); ?>
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
                 
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.unit.name')); ?>
            </td>
            
            <td style="text-align:right;">
                <?php echo CHtml::activeHiddenField($detail, "[$i]unit_price"); ?>
                <span id="unit_price_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'unit_price'))); ?>
                </span>
            </td>
            <td style="text-align:right;">
                <?php echo CHtml::activeTextField($detail, "[$i]discount", array('maxLength' => 5, 'size' => 2,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonSaleProcessType', array(
                            'id' => $detail->id, 
                            'index' => $i,
                            'mode' => 2,
                        )),
                        'success' => 'function(data) {
							$("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#tax_value").html(data.taxValue);
                            $("#grand_total").html(data.grandTotal);
                        }',
                    )),
                )); ?>
            </td>
            <td style="text-align: right;">
                <span id="total_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
                </span>
            </td>    
        </tr>
    <?php endforeach; ?>
        
    <tr style="background-color: aquamarine">
        <td colspan="5" style="text-align:right; font-weight: bold">Total</td>
        <td style="text-align: right; font-weight: bold">
            <span id="total_weight">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->totalWeight)); ?>
            </span>
        </td>   
        <td style="text-align: center; font-weight: bold">
            <span id="total_quantity">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $orderTransaction->totalQuantity)); ?>
            </span>
        </td>
        <td colspan="3" style="text-align: right; font-weight: bold">Sub Total</td>
        <td style="text-align: right">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->header->subTotal)); ?>
            </span>
        </td>
    </tr>           
    <tr style="background-color: aquamarine">
        <td colspan="10" style="text-align:right">Discount</td>
        <td style="text-align: right">
            <?php echo CHtml::activeTextField($orderTransaction->header, "discount", array('size' => 5, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonGrandTotal', array(
                        'id' => $orderTransaction->header->id, 
                    )),
                    'success' => 'function(data) {
                        $("#grand_total").html(data.grandTotal);
                        $("#tax_value").html(data.taxValue);
                    }',
                )),
            )); ?>
        </td>
    </tr>           
    <!--Tax-->
    <tr style="background-color: aquamarine">
        <td colspan="10" style="text-align:right">
            PPN 10% &nbsp;
            <?php echo CHtml::activeCheckBox($orderTransaction->header, 'is_tax', array(
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonGrandTotal', array(
                        'id' => $orderTransaction->header->id, 
                    )),
                    'success' => 'function(data) {
                        $("#grand_total").html(data.grandTotal);
                        $("#tax_value").html(data.taxValue);
                    }',
                )),
            )); ?>   
            &nbsp; Include? &nbsp;
            <?php echo CHtml::activeCheckBox($orderTransaction->header, 'is_tax_included', array(
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonGrandTotal', array(
                        'id' => $orderTransaction->header->id, 
                    )),
                    'success' => 'function(data) {
                        $("#sub_total").html(data.subTotal);
                        $("#grand_total").html(data.grandTotal);
                        $("#tax_value").html(data.taxValue);
                    }',
                )),
            )); ?>            
        </td>
        <td style="text-align: right">
            <span id="tax_value">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->header->calculatedTax)); ?>
            </span>
        </td>
    </tr>

    <tr style="background-color: aquamarine">
        <td colspan="10" style="font-weight: bold; text-align:right">Grand Total</td>
        <td style="text-align: right; font-weight: bold">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->header->grandTotal)); ?>
            </span>
        </td>
    </tr>   
</table>