<?php
$this->breadcrumbs = array(
    'Sale Invoice' => array('deliveryHeaderList'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Sale Invoice View<?php //echo $this->id . '/' . $this->action->id;        ?></h1>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $saleInvoice,
    'attributes' => array(
        array(
            'label' => 'Invoice #',
            'value' => $saleInvoice->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($saleInvoice, 'date'))),
        ),
        array(
            'label' => 'Faktur Pajak #',
            'value' => $saleInvoice->tax_invoice_constant,
        ),
        array(
            'label' => 'Customer',
            'value' => $saleInvoice->customer->company,
        ),
        array(
            'label' => 'Salesman',
            'value' => $saleInvoice->employeeIdSalesman->name,
        ),
        array(
            'label' => 'SJ Customer',
            'value' => $saleInvoice->deliveryHeader->orderTransactionHeader->orderReceiveHeader->customer_delivery_number,
        ),
        array(
            'label' => 'Customer PO ',
            'value' => $saleInvoice->deliveryHeader->orderTransactionHeader->reference_number,
        ),
        array(
            'label' => 'Payment Term',
            'value' => $saleInvoice->deliveryHeader->orderTransactionHeader->customerIdBilling->paymentTerm->name,
        ),
        array(
            'label' => 'Note',
            'value' => $saleInvoice->note,
        ),        
    ),
));
?>

<br />

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'sale-invoice-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'deliveryDetail.orderTransactionDetail.orderReceiveDetail.item_name: Nama Barang',
        'deliveryDetail.orderTransactionDetail.orderReceiveDetail.materialEquivalent.material.name: Material',
        'deliveryDetail.orderTransactionDetail.orderReceiveDetail.processType.name: Proses HT',  
        'deliveryDetail.orderTransactionDetail.orderReceiveDetail.material_hardness: HRC',
        'customerPricingType.pricingType.name: Pricing Type',
        array(
            'header' => 'Quantity',
            'value' => 'number_format($data->quantity, 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Berat',
            'value' => 'number_format($data->weight, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        'deliveryDetail.orderTransactionDetail.orderReceiveDetail.unit.name: Satuan',
        array(
            'header' => 'Harga Satuan',
            'value' => 'number_format($data->unit_price, 2)',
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
            'value' => 'number_format($data->total, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>  
<br />
<table>
    <tr style="background-color: skyblue">
        <td colspan="3" style="text-align: right; width: 30%; font-weight: bold">Sub Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'subTotal')))); ?>
        </td>
    </tr>

    <tr style="background-color: skyblue">
        <td colspan="3" style="font-weight: bold; width: 80%; text-align:right">Discount:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'discount')))); ?>
        </td>
    </tr>
    
    <?php if ($saleInvoice->is_tax): ?>
        <tr style="background-color: skyblue">
            <td colspan="3" style="text-align:right; width: 80%">
                PPN 
                <?php echo CHtml::encode(CHtml::value($saleInvoice, 'taxPercentage')); ?>%
            </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'calculatedTax')))); ?>
            </td>
        </tr>
    <?php endif; ?>

    <tr style="background-color: skyblue">
        <td colspan="3" style="font-weight: bold; width: 80%; text-align:right">Ongkos Kirim:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'shipping_fee')))); ?>
        </td>
    </tr>
    
    <tr style="background-color: skyblue">
        <td colspan="3" style="font-weight: bold; width: 80%; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'grandTotal')))); ?>
        </td>
    </tr>
</table>

<br />

<div id="link">
    <?php echo CHtml::link('Create', array('deliveryHeaderList')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $saleInvoice->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $saleInvoice->id), array('target' => '_blank')); ?>
</div>

