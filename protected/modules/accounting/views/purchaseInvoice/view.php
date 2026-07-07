<?php
$this->breadcrumbs = array(
    'Purchase Invoice' => array('saleOrderHeaderList'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php if (Yii::app()->user->hasFlash('confirm')): ?>
    <div class="flash-success">
        <?php echo Yii::app()->user->getFlash('confirm'); ?>
    </div>
<?php endif; ?>

<?php $this->widget('zii.widgets.CDetailView', array(
    'data' => $purchaseInvoice,
    'attributes' => array(
        array(
            'label' => 'Faktur #',
            'value' => $purchaseInvoice->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $purchaseInvoice->date),
        ),
        array(
            'label' => 'Jatuh Tempo',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $purchaseInvoice->due_date),
        ),
        array(
            'label' => 'Supplier',
            'value' => $purchaseInvoice->supplier->company,
        ),   
        array(
            'label' => 'Supplier Invoice #',
            'value' => $purchaseInvoice->supplier_invoice,
        ),   
        array(
            'label' => 'Supplier Faktur Pajak #',
            'value' => $purchaseInvoice->tax_invoice_number,
        ),   
        array(
            'label' => 'Penerimaan #',
            'value' => $purchaseInvoice->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Catatan',
            'value' => $purchaseInvoice->note,
        ),
    ),
)); ?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchase-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'receiveDetail.purchaseOrderDetail.product_description: Nama Barang',
        'receiveDetail.purchaseOrderDetail.product.productCategory.name: Kategori',
        array(
            'header' => 'Jumlah',
            'value' => 'number_format($data->receiveDetail->quantity, 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        'receiveDetail.purchaseOrderDetail.product.unit.name: Satuan',
        array(
            'header' => 'Harga Satuan',
            'value' => 'number_format($data->receiveDetail->purchaseOrderDetail->unit_price, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format($data->total, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="text-align: right; width: 55%; font-weight: bold">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($purchaseInvoice, 'subTotalQuantity')))); ?>
        </td>
        <td style="text-align: right; width: 30%; font-weight: bold">Sub Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseInvoice, 'subTotal')))); ?>
        </td>
    </tr>
    <?php if ($purchaseInvoice->is_tax): ?>
        <tr style="background-color: skyblue">
            <td colspan="3" style="text-align: right; width: 80%; font-weight: bold">PPN 10%</td>
            <td style="text-align: right; font-weight: bold">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseInvoice, 'calculatedTax')))); ?>
            </td>
        </tr>
    <?php endif; ?>
    <?php if ($purchaseInvoice->is_income_tax): ?>
        <tr style="background-color: skyblue">
            <td colspan="3" style="text-align: right; width: 80%; font-weight: bold">PPN 2%</td>
            <td style="text-align: right; font-weight: bold">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseInvoice, 'calculatedIncomeTax')))); ?>
            </td>
        </tr>
    <?php endif; ?>
    <tr style="background-color: skyblue">
        <td colspan="3" style="font-weight: bold; width: 80%; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseInvoice, 'grandTotal')))); ?>
        </td>
    </tr>
</table>

<div id="link">
    <?php echo CHtml::link('Create', array('saleOrderHeaderList')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $purchaseInvoice->id)); ?>
</div>