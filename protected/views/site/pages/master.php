<?php
$this->pageTitle = Yii::app()->name . ' - Master';
$this->breadcrumbs = array(
    'Kanetsu Tekno',
);
?>
<h1>Halaman Master</h1>

<div class="form">
    <?php if (Yii::app()->user->checkAccess('master')): ?>   
        <fieldset>
            <legend>Data Produksi</legend>
            <ul style="display: table-cell; width: 800px">
                <li style="width: 50%"><?php echo CHtml::link('Material', array('/admin/material/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Carburizing', array('/admin/carburizing/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Nitriding Lot #', array('/admin/nitridingLot/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Nitriding Depth', array('/admin/nitridingDepth/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Annealing', array('/admin/annealing/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Normalizing', array('/admin/normalizing/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Stress Tempering', array('/admin/stressTempering/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Stress Relieving', array('/admin/stressRelieving/admin')); ?></li>
                <br class="clear" />      
            </ul>
        </fieldset>
        <fieldset>
            <legend>Data Transaksi</legend>
            <ul style="display: table-cell; width: 800px">
                <li style="width: 50%"><?php echo CHtml::link('Sales Process Type', array('/admin/processType/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Sales Pricing Type', array('/admin/pricingType/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Customer', array('/admin/customer/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Supplier', array('/admin/supplier/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Produk', array('/admin/product/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Produk Kategori', array('/admin/productCategory/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Satuan', array('/admin/unit/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Employee', array('/admin/employee/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Mesin', array('/admin/machine/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Payment Term', array('/admin/paymentTerm/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Payment Type', array('/admin/paymentType/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Account', array('/admin/account/admin')); ?></li>
                <br class="clear" />       
                <li style="width: 50%"><?php echo CHtml::link('Account Category', array('/admin/accountCategory/admin')); ?></li>
                <br class="clear" />          
                <li style="width: 50%"><?php echo CHtml::link('Faktur Pajak', array('/admin/taxNumber/admin')); ?></li>
                <br class="clear" />         
            </ul>
        </fieldset>
    <?php endif; ?>
</div>