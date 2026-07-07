<?php
//$purchase as a PurchaseHeader model

$this->breadcrumbs = array(
    'Purchase' => array('/transaction/purchase/create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Purchase Order View<?php //echo $this->id . '/' . $this->action->id;    ?></h1>
<?php if (Yii::app()->user->hasFlash('confirm')): ?>
    <div class="flash-success">
        <?php echo Yii::app()->user->getFlash('confirm'); ?>
    </div>
<?php endif; ?>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $purchaseOrder,
    'attributes' => array(
        array(
            'label' => 'Order Pembelian #',
            'value' => $purchaseOrder->getCodeNumber(PurchaseOrderHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($purchaseOrder, 'date'))),
        ),
        array(
            'label' => 'Supplier',
            'value' => $purchaseOrder->supplier->company,
        ),       
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($purchaseOrder, 'note')),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchase-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'htmlOptions' => array(
        'margin' => '0px'
    ),
    'columns' => array(
        'product_description: Nama Barang',
        array(
            'header' => 'Quantity',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "quantity")), 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Satuan',
            'value' => 'CHtml::encode(CHtml::value($data, "product.unit.name"))',
        ),
        array(
            'header' => 'Harga',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "unit_price")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
         array(
            'header' => 'Diskon (%)',
            'value' => 'number_format($data->discount, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "total")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="text-align: right; width: 58%; font-weight: bold">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($purchaseOrder, 'subTotalQuantity')))); ?>
        </td>
        <td style="text-align: right; width: 30%; font-weight: bold">Sub Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseOrder, 'subTotal')))); ?>
        </td>
    </tr>

    <?php if ($purchaseOrder->is_tax): ?>
        <tr style="background-color: skyblue">
            <td colspan="3" style="text-align:right; width: 80%">
                PPN 
                <?php echo CHtml::encode(CHtml::value($purchaseOrder, 'taxPercentage')); ?>%
            </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseOrder, 'calculatedTax')))); ?>
            </td>
        </tr>
    <?php endif; ?>

    <?php if ($purchaseOrder->is_income_tax): ?>
        <tr style="background-color: skyblue">
            <td colspan="3" style="text-align:right; width: 80%">
                PPN 
                <?php echo CHtml::encode(CHtml::value($purchaseOrder, 'incomeTaxPercentage')); ?>%
            </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseOrder, 'calculatedIncomeTax')))); ?>
            </td>
        </tr>
    <?php endif; ?>

    <tr style="background-color: skyblue">
        <td colspan="3" style="font-weight: bold; width: 80%; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseOrder, 'grandTotal')))); ?>
        </td>
    </tr>



</table>

<br />

<br />
<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $purchaseOrder->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $purchaseOrder->id), array('target' => '_blank')); ?>
</div>
<br />
