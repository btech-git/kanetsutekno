<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 10%">Code</th>
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width: 5%">Quantity</th>
        <th style="text-align: center; width: 5%">Satuan</th>
        <th style="text-align: center; width: 15%">Harga</th>
        <th style="text-align: center">Diskon (%)</th>
        <th style="text-align: center; width: 15%">Total</th>
        <th style="text-align: center; width: 5%"></th>
    </tr>

    <?php foreach ($purchaseOrder->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td style="text-align: center">
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'product.code')); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]product_description", array('size' => 30, 'maxLength' => 100)); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $purchaseOrder->header->id, 'index' => $i)),
                        'success' => 'function(data) {
							$("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#sub_total_qty").html(data.subTotalQuantity);
                            $("#tax_value").html(data.taxValue);
                            $("#income_tax_value").html(data.incomeTaxValue);
                            $("#grand_total").html(data.grandTotal);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?>
            </td>
            
            <td style="text-align: right">
                <?php echo CHtml::activeTextField($detail, "[$i]unit_price", array(
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $purchaseOrder->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#tax").html(data.tax);
                            $("#tax_value").html(data.taxValue);
                            $("#income_tax_value").html(data.incomeTaxValue);
                            $("#grand_total").html(data.grandTotal);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'unit_price'); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]discount", array('size' => 5, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $purchaseOrder->header->id, 'index' => $i)),
                        'success' => 'function(data) {
							$("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#sub_total_qty").html(data.subTotalQuantity);
                            $("#tax_value").html(data.taxValue);
                            $("#income_tax_value").html(data.incomeTaxValue);
                            $("#grand_total").html(data.grandTotal);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
            
            <td style="text-align: right">
                <span id="total_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
                </span>
            </td>
            
            <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveProduct', array('id' => $purchaseOrder->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    )); ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td style="text-align: right; font-weight: bold" colspan="2">Total:</td>
        <td style="text-align: left; font-weight: bold">
            <span id="sub_total_qty">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseOrder->subTotalQuantity)); ?>
            </span>
        </td>
        <td style="text-align: right; font-weight: bold" colspan="3">Sub Total:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->subTotal)); ?>
            </span>
        </td>
        <td></td>
    </tr>

    <tr id="tax_tr" style="background-color: aquamarine">
        <td colspan="6" style="text-align:right">
            PPN 10% &nbsp;
            <?php echo CHtml::activeCheckBox($purchaseOrder->header, 'is_tax',array(
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonTaxTotal', array('id' => $purchaseOrder->header->id)), //index is any number
                    'success' => 'function(data) {
                        $("#tax_value").html(data.taxValue);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )) . 'hideShowTotalAndPpn();',
            )); ?>            
        </td>
        <td style="text-align: right">
            <span id="tax_value">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->calculatedTax)); ?>
            </span>
        </td>
        <td></td>
    </tr>
    
    <tr id="income_tax_tr" style="background-color: aquamarine">
        <td colspan="6" style="text-align:right">
            PPh 2% &nbsp;
            <?php echo CHtml::activeCheckBox($purchaseOrder->header, 'is_income_tax',array(
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonTaxTotal', array('id' => $purchaseOrder->header->id)), //index is any number
                    'success' => 'function(data) {
                        $("#income_tax_value").html(data.incomeTaxValue);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )) . 'hideShowTotalAndPpn();',
            )); ?>            
        </td>
        <td style="text-align: right">
            <span id="income_tax_value">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->calculatedIncomeTax)); ?>
            </span>
        </td>
        <td></td>
    </tr>
    
    <tr style="background-color: aquamarine">
        <td colspan="6" style="font-weight: bold; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->grandTotal)); ?>
            </span>
        </td>
        <td></td>
    </tr>


</table>

<script>
    //hide total and ppn when page starts. Since the default value is non-tax, it will always hide the total and ppn.
    window.onload = hideShowTotalAndPpn();

    function hideShowTotalAndPpn()
    {
    var isTax = document.getElementById('PurchaseOrderHeader_is_tax').value;

    if (isTax == 0){
    //document.getElementById('total_tr').style.display = 'none';
    document.getElementById('tax_tr').style.display = 'none';
    }
    else{
    //document.getElementById('total_tr').style.display = '';
    document.getElementById('tax_tr').style.display = '';
    }
    }
</script>