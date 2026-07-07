<?php
$this->breadcrumbs = array(
    'Quotation' => array('orderReceiveHeaderList'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Penawaran View</h1>

<?php if (Yii::app()->user->hasFlash('confirm')): ?>
    <div class="flash-success">
        <?php echo Yii::app()->user->getFlash('confirm'); ?>
    </div>
<?php endif; ?>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $orderTransaction,
    'attributes' => array(
        array(
            'label' => 'Penawaran #',
            'value' => $orderTransaction->getCodeNumber(OrderTransactionHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($orderTransaction, 'date'))),
        ),
        array(
            'label' => 'Penerimaan #',
            'value' => $orderTransaction->orderReceiveHeader->getCodeNumber(OrderReceiveHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Customer Penagihan',
            'value' => CHtml::encode(CHtml::value($orderTransaction, 'customerIdBilling.company')),
        ),
        array(
            'label' => 'Customer Pengiriman',
            'value' => CHtml::encode(CHtml::value($orderTransaction, 'customerIdShipping.company')),
        ),
        array(
            'label' => 'SJ Customer #',
            'value' => CHtml::encode(CHtml::value($orderTransaction, 'orderReceiveHeader.customer_delivery_number')),
        ),
        array(
            'label' => 'Customer PO #',
            'value' => CHtml::encode(CHtml::value($orderTransaction, 'reference_number')),
        ),
        array(
            'label' => 'Payment Term',
            'value' => CHtml::encode(CHtml::value($orderTransaction, 'customerIdBilling.paymentTerm.name')),
        ),
        array(
            'label' => 'Salesman',
            'value' => CHtml::encode(CHtml::value($orderTransaction, 'customerIdBilling.employeeIdSalesman.name')),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($orderTransaction, 'note')),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'order-transaction-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'htmlOptions' => array(
        'margin' => '0px'
    ),
    'columns' => array(
        array(
            'header' => 'Nama Barang',
            'value' => 'CHtml::value($data, "orderReceiveDetail.item_name")',
        ),        
        array(
            'header' => 'Material',
            'value' => 'CHtml::value($data, "orderReceiveDetail.material_name")',
        ), 
        array(
            'header' => 'Proses HT',
            'value' => 'CHtml::value($data, "orderReceiveDetail.processType.name")',
        ),  
        array(
            'header' => 'HRC',
            'value' => 'CHtml::value($data, "orderReceiveDetail.material_hardness")',
        ),  
        array(
            'header' => 'Pricing Type',
            'value' => 'CHtml::value($data, "customerPricingType.pricingType.name")',
        ),         
        array(
            'header' => 'Berat (kg)',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "weight")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Quantity',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "quantity")),0)',
            'htmlOptions' => array(
                'style' => 'text-align: center; width: 10%',
            ),
        ),
        array(
            'header' => 'Satuan',
            'value' => 'CHtml::encode(CHtml::value($data, "orderReceiveDetail.unit.name"))',
        ),        
        array(
            'header' => 'Harga',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "unit_price")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),        
        array(
            'header' => 'Disc (%)',
            'value' => 'CHtml::encode(CHtml::value($data, "discount"))',
            'htmlOptions' => array(
                'style' => 'text-align: center; width: 10%',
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
    <tr style="background-color: aquamarine">
        <td style="text-align:right; font-weight: bold; width: 40%">Total</td>
        <td style="text-align: right; font-weight: bold; width: 13%">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->totalWeight)); ?>
        </td>   
        <td style="text-align: center; font-weight: bold; width: 13%">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $orderTransaction->totalQuantity)); ?>
        </td>
        <td style="text-align: right; font-weight: bold; width: 20%">Sub Total</td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->subTotal)); ?>
        </td>
    </tr>           
    <tr style="background-color: aquamarine">
        <td colspan="4" style="text-align:right">Discount</td>
        <td style="text-align: right">
            - <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->discount)); ?>
        </td>
    </tr>           
    <!--Tax-->
    <tr style="background-color: aquamarine">
        <td colspan="4" style="text-align:right">
            PPN 10%           
        </td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->calculatedTax)); ?>
        </td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="4" style="font-weight: bold; text-align:right">Grand Total</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->grandTotal)); ?>
        </td>
    </tr>   
</table>

<br /><br />

<div id="link">
    <?php echo CHtml::link('Create', array('orderReceiveHeaderList')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $orderTransaction->id)); ?>
    <?php if ((int)$orderTransaction->is_approved === 0): ?>
        <?php echo CHtml::link('Print Penawaran', array('memo', 'id' => $orderTransaction->id), array('target' => '_blank')); ?>
    <?php else: ?>
        <?php echo CHtml::link('Print Invoice', array('memoInvoice', 'id' => $orderTransaction->id), array('target' => '_blank')); ?>
    <?php endif; ?>
</div>

<br />

<?php if ((int)$orderTransaction->is_approved === 0): // && Yii::app()->user->checkAccess('administrator')): ?>
    <div>
        <?php echo CHtml::beginForm(); ?>
        <?php echo CHtml::submitButton('Confirm Sales Order', array('name' => 'Submit')); ?>
        <?php echo CHtml::endForm(); ?>
    </div>
<?php endif; ?>