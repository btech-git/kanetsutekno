<?php
$this->pageTitle = Yii::app()->name . ' - Transaction';
$this->breadcrumbs = array(
    'Kanetsu Tekno',
);
?>
<h1>Halaman Transaksi</h1>

<div class="form">
    <?php /*if (Yii::app()->user->checkAccess('saleOrderCreate') ||
        Yii::app()->user->checkAccess('workOrderCreate') ||
        Yii::app()->user->checkAccess('certificateCreate')): */
    ?>      
        <fieldset>
            <legend>Produksi</legend>
            <ul style="display: table-cell; width: 800px">
                <?php //if (Yii::app()->user->checkAccess('saleOrderCreate')): ?>               
                    <li style="width: 50%">
                        <?php echo CHtml::link('Order Receive', array('/transaction/orderReceive/create')); ?>
                    </li>
                    <br class="clear" />
                <?php //endif; ?>
                <?php //if (Yii::app()->user->checkAccess('saleOrderCreate')): ?>               
                    <li style="width: 50%">
                        <?php echo CHtml::link('Order Sheet', array('/transaction/saleOrder/orderReceiveList')); ?>
                    </li>
                    <br class="clear" />
                <?php //endif; ?>
                <?php //if (Yii::app()->user->checkAccess('workOrderCreate')): ?>               
                    <li style="width: 50%">
                        <?php echo CHtml::link('Perintah Kerja', array('/transaction/workOrder/saleOrderList')); ?>
                    </li>
                    <br class="clear" />
                <?php //endif; ?>
                <?php //if (Yii::app()->user->checkAccess('workOrderCreate')):  ?>               
                    <li style="width: 50%">
                        <?php echo CHtml::link('Batch Process', array('/transaction/batchProcess/create')); ?>
                    </li>
                    <br class="clear" />
                <?php //endif; ?>
                <?php //if (Yii::app()->user->checkAccess('workOrderCreate')):  ?>               
                    <li style="width: 50%">
                        <?php echo CHtml::link('Process Heating', array('/transaction/processHeating/batchProcessList')); ?>
                    </li>
                    <br class="clear" />
                <?php //endif; ?>
                <?php //if (Yii::app()->user->checkAccess('workOrderCreate')):  ?>               
                    <li style="width: 50%">
                        <?php echo CHtml::link('Process Tempering 1', array('/transaction/processTempering1/create')); ?>
                    </li>
                    <br class="clear" />
                <?php //endif; ?>
                <?php //if (Yii::app()->user->checkAccess('workOrderCreate')):  ?>               
                    <li style="width: 50%">
                        <?php echo CHtml::link('Process Tempering 2', array('/transaction/processTempering2/create')); ?>
                    </li>
                    <br class="clear" />
                <?php //endif; ?>
                <?php //if (Yii::app()->user->checkAccess('workOrderCreate')):  ?>               
                    <li style="width: 50%">
                        <?php echo CHtml::link('Process Tempering 3', array('/transaction/processTempering3/create')); ?>
                    </li>
                    <br class="clear" />
                <?php //endif; ?>
                <?php //if (Yii::app()->user->checkAccess('certificateCreate')): ?>               
                    <li style="width: 50%">
                        <?php echo CHtml::link('Certificate', array('/transaction/certificate/workOrderList')); ?>
                    </li>
                    <br class="clear" />
                <?php //endif; ?>  
            </ul>
        </fieldset>

    <?php //endif; ?>  
    <?php /*if (Yii::app()->user->checkAccess('transactionOrderCreate') ||
        Yii::app()->user->checkAccess('deliveryTransactionCreate') ||
        Yii::app()->user->checkAccess('saleInvoiceCreate') ||
        Yii::app()->user->checkAccess('purchaseOrderCreate') ||
        Yii::app()->user->checkAccess('receiveCreate') ||
        Yii::app()->user->checkAccess('purchaseInvoiceCreate') ||
        Yii::app()->user->checkAccess('purchasePaymentCreate')):*/
    ?>  
        <fieldset>
            <legend>Penjualan</legend>
            <ul style="display: table-cell; width: 800px">
                <?php //if (Yii::app()->user->checkAccess('workOrderCreate')): ?>               
                    <li style="width: 50%">
                        <?php echo CHtml::link('Customer Order Status', array('/transaction/workOrder/productionStatus')); ?>
                    </li>
                    <br class="clear" />
                <?php //endif; ?>
                <li style="width: 50%">
                    <?php echo CHtml::link('Sales Order', array('/transaction/orderTransaction/orderReceiveHeaderList')); ?>
                </li>
                <br class="clear" />             
                <?php //if (Yii::app()->user->checkAccess('deliveryTransactionCreate')): ?>     
                    <li style="width: 50%">
                        <?php echo CHtml::link('Pengiriman', array('/transaction/delivery/transactionOrderList')); ?>
                    </li>
                    <br class="clear" />

                    <li style="width: 50%">
                        <?php echo CHtml::link('Invoice', array('/transaction/orderTransaction/adminInvoice')); ?>
                    </li>
                    <br class="clear" />
                    <li style="width: 50%">
                        <?php echo CHtml::link('E-Faktur Pajak', array('/transaction/orderTransaction/adminTax')); ?>
                    </li>
                    <br class="clear" />
                <?php //endif; ?>               
                <?php //if (Yii::app()->user->checkAccess('purchaseOrderCreate')): ?>               
                    <li style="width: 50%">
                        <?php echo CHtml::link('Pembayaran', array('/accounting/salePayment/create')); ?>
                    </li>
                    <br class="clear" />    
                <?php //endif; ?>           
            </ul>
        </fieldset>
    <?php //endif; ?>  
    <fieldset>
        <legend>Pembelian</legend>
        <ul style="display: table-cell; width: 800px">
            <li style="width: 50%">
                <?php echo CHtml::link('Purchase Order', array('/transaction/purchaseOrder/create')); ?>
            </li>
            <br class="clear" />             
            <?php //if (Yii::app()->user->checkAccess('receiveCreate')): ?>               
                <li style="width: 50%">
                    <?php echo CHtml::link('Receive', array('/transaction/receive/purchaseOrderHeaderList')); ?>
                </li>
                <br class="clear" />  
            <?php //endif; ?>               
            <?php //if (Yii::app()->user->checkAccess('purchaseInvoiceCreate')): ?>               
                <li style="width: 50%">
                    <?php echo CHtml::link('Invoice', array('/accounting/purchaseInvoice/receiveHeaderList')); ?>
                </li>
                <br class="clear" />
            <?php //endif; ?>               
            <?php //if (Yii::app()->user->checkAccess('purchasePaymentCreate')): ?>               
                <li style="width: 50%">
                    <?php echo CHtml::link('Pelunasan', array('/accounting/purchasePayment/create')); ?>
                </li>
                <br class="clear" />
            <?php //endif; ?>   
        </ul>
    </fieldset>
    <fieldset>
        <legend>Accounting</legend>
        <ul style="display: table-cell; width: 800px">
            <?php //if (Yii::app()->user->checkAccess('depositCreate')): ?> 
                <li style="width: 50%">
                    <?php echo CHtml::link('Pengeluaran Kas / Bank', array('/accounting/expense/create')); ?>
                </li>
                <br class="clear" />
            <?php //endif; ?>   
            <?php //if (Yii::app()->user->checkAccess('expenseCreate')): ?> 
                <li style="width: 50%">
                    <?php echo CHtml::link('Penerimaan Kas / Bank', array('/accounting/deposit/create')); ?>
                </li>
                <br class="clear" />
            <?php //endif; ?>   
            <?php //if (Yii::app()->user->checkAccess('journalVoucherCreate')): ?> 
                <li style="width: 50%">
                    <?php echo CHtml::link('Jurnal Umum', array('/accounting/journalVoucher/create')); ?>
                </li>
                <br class="clear" />
            <?php //endif; ?>   
        </ul>
    </fieldset>
</div>
