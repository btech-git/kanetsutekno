<?php $this->breadcrumbs = array(
    'Sale Payment' => array('create'),
    'View',
); ?>

<h1>View Pembayaran Penjualan</h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $salePayment,
    'attributes' => array(
        array(
            'label' => 'Pelunasan #',
            'value' => $salePayment->getCodeNumber(SalePaymentHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($salePayment, 'date'))),
        ),
        array(
            'label' => 'Customer',
            'value' => CHtml::encode(CHtml::value($salePayment, 'customer.company')),
        ),
        array(
            'label' => 'Jenis Pembayaran',
            'value' => CHtml::encode(CHtml::value($salePayment, 'paymentType.name')),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($salePayment, 'note')),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'sale-payment-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        array(
            'header' => 'Invoice Penjualan #',
            'value' => '$data->orderTransactionHeader->getCodeNumber(OrderTransactionHeader::CN_CONSTANT)',
        ),
        array(
            'header' => 'Tanggal',
            'value' => 'CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", 
				CHtml::value($data, "orderTransactionHeader.date")))'
        ),
        array(
            'header' => 'Akun',
            'value' => '$data->account->name',
        ),
        array(
            'header' => 'Total Invoice',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "orderTransactionHeader.grand_total")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'PPh 23',
            'value' => '($data->is_tax_income == 0) ? "0%" : "2%"',
            'htmlOptions' => array(
                'style' => 'text-align: center',
            ),
        ),
        array(
            'header' => 'Jumlah Bayar',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "amount")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Memo',
            'value' => '$data->memo',
        ),
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; text-align: right; width: 80%">TOTAL Invoice</td>
        <td style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $salePayment->totalInvoice)); ?></td>
    </tr>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; text-align: right; width: 80%">TOTAL Bayar</td>
        <td style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $salePayment->totalAmount)); ?></td>
    </tr>
</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $salePayment->id)); ?>
    <?php //echo CHtml::link('Print', array('memo', 'id' => $salePayment->id), array('target' => '_blank')); ?>
</div>