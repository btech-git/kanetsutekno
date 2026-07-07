<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($deliveryHeader->header); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $deliveryHeader->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php echo CHtml::error($deliveryHeader->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Penerimaan #', false); ?>
                <?php echo $deliveryHeader->header->orderTransactionHeader->orderReceiveHeader->getCodeNumber(OrderReceiveHeader::CN_CONSTANT); ?>
            </div>    

            <div class="row">
                <?php echo CHtml::label('Sales Order #', false); ?>
                <?php echo $deliveryHeader->header->orderTransactionHeader->getCodeNumber(OrderTransactionHeader::CN_CONSTANT); ?>
            </div>    

            <div class="row">
                <?php echo CHtml::label('Customer SJ #', ''); ?>
                <?php echo CHtml::encode(CHtml::value($deliveryHeader->header, 'orderTransactionHeader.orderReceiveHeader.customer_delivery_number')); ?>
            </div>   
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Customer Billing', ''); ?>
                <?php echo CHtml::encode(CHtml::value($deliveryHeader->header, 'orderTransactionHeader.customerIdBilling.company')); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Customer Shipping', ''); ?>
                <?php echo CHtml::encode(CHtml::value($deliveryHeader->header, 'orderTransactionHeader.customerIdShipping.company')); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('PO Customer #', false); ?>
                <?php echo CHtml::encode(CHtml::value($deliveryHeader->header, 'orderTransactionHeader.reference_number')); ?>
            </div>     
            
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($deliveryHeader->header, 'note', array('rows' => 3, 'cols' => 30)); ?>
                <?php echo CHtml::error($deliveryHeader->header, 'note'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('deliveryHeader' => $deliveryHeader)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>
</div><!-- form -->
