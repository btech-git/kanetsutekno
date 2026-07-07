<?php
$this->pageTitle = Yii::app()->name . ' - Laporan';
$this->breadcrumbs = array(
    'Kanetsu Tekno',
);
?>
<h1>Halaman Laporan</h1>

<div class="form">
    <fieldset>
        <legend>Produksi</legend>
        <ul style="display: table-cell; width: 800px">
            <li style="width: 50%"><?php echo CHtml::link('Report Order Sheet', array('/report/saleOrderSummary/summary')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Report Work Order', array('/report/workOrderSummary/summary')); ?></li>
            <br class="clear" />    
            <li style="width: 50%"><?php echo CHtml::link('Report Certificate', array('/report/certificateSummary/summary')); ?></li>
            <br class="clear" />             
            <br/>
                      
        </ul>
    </fieldset>    
    <fieldset>
        <legend>Penjualan</legend>
        <ul style="display: table-cell; width: 800px">
            <li style="width: 50%"><?php echo CHtml::link('Total Kiloan', array('/report/saleWeight/summary')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Penjualan (Summary)', array('/report/orderTransactionShort/summary')); ?></li>
            <br class="clear" />    
            <li style="width: 50%"><?php echo CHtml::link('Penjualan (Detail)', array('/report/orderTransactionLong/summary')); ?></li>
            <br class="clear" />    
            <li style="width: 50%"><?php echo CHtml::link('Pengiriman (Summary)', array('/report/deliveryShort/summary')); ?></li>
            <br class="clear" />    
            <li style="width: 50%"><?php echo CHtml::link('Pengiriman (Detail)', array('/report/deliveryLong/summary')); ?></li>
            <br class="clear" />       
            <li style="width: 50%"><?php echo CHtml::link('Pelunasan (Summary)', array('/report/purchasePaymentSummary/summary')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Pelunasan (Detail)', array('/report/purchasePayment/summary')); ?></li>
            <br class="clear" />              
        </ul>
    </fieldset>
    <fieldset>
        <legend>Pembelian</legend>
        <ul style="display: table-cell; width: 800px">
            <li style="width: 50%"><?php echo CHtml::link('Purchase Order (Summary)', array('/report/purchaseOrderSummary/summary')); ?></li>
            <br class="clear" />    
            <li style="width: 50%"><?php echo CHtml::link('Purchase Order (Detail)', array('/report/purchaseOrder/summary')); ?></li>
            <br class="clear" />    
            <li style="width: 50%"><?php echo CHtml::link('Penerimaan (Summary)', array('/report/receiveShort/summary')); ?></li>
            <br class="clear" />    
            <li style="width: 50%"><?php echo CHtml::link('Penerimaan (Detail)', array('/report/receiveLong/summary')); ?></li>
            <br class="clear" />    
            <li style="width: 50%"><?php echo CHtml::link('Invoice (Summary)', array('/report/purchaseInvoiceSummary/summary')); ?></li>
            <br class="clear" />    
            <li style="width: 50%"><?php echo CHtml::link('Invoice (Detail)', array('/report/purchaseInvoice/summary')); ?></li>
            <br class="clear" />       
            <li style="width: 50%"><?php echo CHtml::link('Payment (Summary)', array('/report/purchasePaymentSummary/summary')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Payment (Detail)', array('/report/purchasePayment/summary')); ?></li>
            <br class="clear" />              
        </ul>
    </fieldset>
    <?php if (Yii::app()->user->checkAccess('depositReport') ||
            Yii::app()->user->checkAccess('expenseReport') ||
            Yii::app()->user->checkAccess('journalVoucherReport')
    ): ?>
        <fieldset>
            <legend>Keuangan</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('expenseReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pengeluaran Kas / Bank', array('/report/expense/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('depositReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Penerimaan Kas / Bank', array('/report/deposit/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('journalVoucherReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Jurnal Umum', array('/report/journalVoucher/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Buku Besar', array('/report/generalLedger/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>    
</div>