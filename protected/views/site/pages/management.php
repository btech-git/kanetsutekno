<?php
$this->pageTitle = Yii::app()->name . ' - Management';
$this->breadcrumbs = array(
    'Kanetsu Tekno',
);
?>
<h1>Halaman Management</h1>

<div class="form">
    <?php if (Yii::app()->user->checkAccess('saleOrderEdit') ||
        Yii::app()->user->checkAccess('workOrderEdit') ||            
        Yii::app()->user->checkAccess('certificateEdit')): 
    ?>      
    <fieldset>
        <legend>Produksi</legend>
        <ul style="display: table-cell; width: 800px">
            <?php //if (Yii::app()->user->checkAccess('saleOrderEdit')): ?>                
                <li style="width: 50%"><?php echo CHtml::link('Order Receive', array('/transaction/orderReceive/admin')); ?></li>
                <br class="clear" />               
                <li style="width: 50%"><?php echo CHtml::link('Order Sheet', array('/transaction/saleOrder/admin')); ?></li>
                <br class="clear" />
            <?php //endif; ?>              
            <?php //if (Yii::app()->user->checkAccess('workOrderEdit')): ?>                
                <li style="width: 50%"><?php echo CHtml::link('Perintah Kerja', array('/transaction/workOrder/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%">
                    <?php echo CHtml::link('Batch Process', array('/transaction/batchProcess/admin')); ?>
                </li>
                <br class="clear" />
                <li style="width: 50%">
                    <?php echo CHtml::link('Process Heating', array('/transaction/processHeating/admin')); ?>
                </li>
                <br class="clear" />
                <li style="width: 50%">
                    <?php echo CHtml::link('Process Tempering 1', array('/transaction/processTempering1/admin')); ?>
                </li>
                <br class="clear" />
                <li style="width: 50%">
                    <?php echo CHtml::link('Process Tempering 2', array('/transaction/processTempering2/admin')); ?>
                </li>
                <br class="clear" />
                <li style="width: 50%">
                    <?php echo CHtml::link('Process Tempering 3', array('/transaction/processTempering3/admin')); ?>
                </li>
                <br class="clear" />
            <?php //endif; ?>
          <?php //if (Yii::app()->user->checkAccess('certificateEdit')): ?>                
            <li style="width: 50%"><?php echo CHtml::link('Certificate', array('/transaction/certificate/admin')); ?></li>
            <br class="clear" />
          <?php //endif; ?>              
        </ul>
    </fieldset>
    <?php endif; ?>
    <fieldset>
        <legend>Penjualan</legend>
        <ul style="display: table-cell; width: 800px">
            <li style="width: 50%">
                <?php echo CHtml::link('Sales Order', array('/transaction/orderTransaction/admin')); ?>
            </li>
            <br class="clear" />             
            <?php //if (Yii::app()->user->checkAccess('deliveryTransactionEdit')): ?>     
                <li style="width: 50%">
                    <?php echo CHtml::link('Pengiriman', array('/transaction/delivery/admin')); ?>
                </li>
                <br class="clear" />

                <li style="width: 50%">
                    <?php echo CHtml::link('Invoice', array('/accounting/saleInvoice/admin')); ?>
                </li>
                <br class="clear" />
            <?php //endif; ?>               
            <?php if (Yii::app()->user->checkAccess('salePaymentEdit')): ?>               
                <li style="width: 50%">
                    <?php echo CHtml::link('Pembayaran', array('/accounting/salePayment/admin')); ?>
                </li>
                <br class="clear" />    
            <?php endif; ?>           
        </ul>
    </fieldset>
    <fieldset>
        <legend>Pembelian</legend>
        <ul style="display: table-cell; width: 800px">
            <li style="width: 50%">
                <?php echo CHtml::link('Purchase Order', array('/transaction/purchaseOrder/admin')); ?>
            </li>
            <br class="clear" />             
            <?php //if (Yii::app()->user->checkAccess('receiveEdit')): ?>               
                <li style="width: 50%">
                    <?php echo CHtml::link('Receive', array('/transaction/receive/admin')); ?>
                </li>
                <br class="clear" />  
            <?php //endif; ?>               
            <?php //if (Yii::app()->user->checkAccess('purchaseInvoiceEdit')): ?>               
                <li style="width: 50%">
                    <?php echo CHtml::link('Invoice', array('/accounting/purchaseInvoice/admin')); ?>
                </li>
                <br class="clear" />
            <?php //endif; ?>               
            <?php //if (Yii::app()->user->checkAccess('purchasePaymentEdit')): ?>               
                <li style="width: 50%">
                    <?php echo CHtml::link('Pelunasan', array('/accounting/purchasePayment/admin')); ?>
                </li>
                <br class="clear" />
            <?php //endif; ?>   
        </ul>
    </fieldset>
    <fieldset>
        <legend>Accounting</legend>
        <ul style="display: table-cell; width: 800px">
            <?php //if (Yii::app()->user->checkAccess('depositEdit')): ?> 
                <li style="width: 50%">
                    <?php echo CHtml::link('Pengeluaran Kas / Bank', array('/accounting/expense/admin')); ?>
                </li>
                <br class="clear" />
            <?php //endif; ?>   
            <?php //if (Yii::app()->user->checkAccess('expenseEdit')): ?> 
                <li style="width: 50%">
                    <?php echo CHtml::link('Penerimaan Kas / Bank', array('/accounting/deposit/admin')); ?>
                </li>
                <br class="clear" />
            <?php //endif; ?>   
        </ul>
    </fieldset>
</div>