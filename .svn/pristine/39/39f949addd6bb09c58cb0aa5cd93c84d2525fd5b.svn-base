<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center">Kategori</th>
        <th style="text-align: center">Jumlah</th>
        <th style="text-align: center">Satuan</th>
        <th style="text-align: center">Harga Satuan</th>
        <th style="text-align: center">Diskon</th>
        <th style="text-align: center">Total</th>
    </tr>
    <?php foreach ($purchaseInvoice->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]receive_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseOrderDetail.product_description')); ?>
            </td>

            <td style="text-align:center; width: 15%">
                <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseOrderDetail.product.productCategory.name')); ?>
            </td>

            <td style="text-align:center; width: 10%">
                <?php echo CHtml::activeHiddenField($detail, "[$i]quantity"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'quantity')); ?>
            </td>
            <td style="text-align: center; width: 10%">
                <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseOrderDetail.product.unit.name')); ?>
            </td>
            <td style="text-align:right; width: 15%">
                <?php echo CHtml::activeHiddenField($detail, "[$i]unit_price"); ?>
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'unit_price'))); ?>
            </td>
            <td style="text-align:center; width: 10%">
                <?php echo CHtml::activeHiddenField($detail, "[$i]discount"); ?>
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'discount'))); ?>
            </td>
            <td style="text-align: right; width: 15%">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->total)); ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td colspan="2" style="text-align: right">Total:</td>
        <td style="text-align: center">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->header->receiveHeader->getSubTotalQuantity())); ?>

        </td>
        <td colspan="3" style="text-align: right">Sub Total:</td>
        <td style="text-align: right">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->getSubTotal())); ?>
            </span>
        </td>
    </tr>
    <tr id="tax_tr" style="background-color: aquamarine">
        <td colspan="6" style="text-align:right">
            PPN 
            <span id="taxPercentage">
                <?php echo CHtml::encode(CHtml::value($purchaseInvoice, 'taxPercentage')); ?>
            </span>
            %
        </td>
        <td style="text-align: right">
            <span id="taxValue">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->calculatedTax)); ?>
            </span>
        </td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="6" style="text-align:right">
            PPh
            <span id="incomeTaxPercentage">
                <?php echo CHtml::encode(CHtml::value($purchaseInvoice, 'incomeTaxPercentage')); ?>
            </span>
            %
        </td>
        <td style="text-align: right">
            <span id="incomeTaxValue">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->calculatedIncomeTax)); ?>
            </span>
        </td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="6" style="font-weight: bold; text-align: right">Grand Total:</td>
        <td style="font-weight: bold; text-align: right">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->getGrandTotal())); ?>
            </span>
        </td>
    </tr>

</table>

<script>
    //hide total and ppn when page starts. Since the default value is non-tax, it will always hide the total and ppn.
    window.onload = hideShowTotalAndPpn();

    function hideShowTotalAndPpn()
    {
    var isTax = document.getElementById('PurchaseInvoiceHeader_is_tax').value;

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

