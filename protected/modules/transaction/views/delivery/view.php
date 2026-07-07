<?php
$this->breadcrumbs = array(
    'Delivery' => array('transactionOrderList'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Delivery View <?php //echo $this->id . '/' . $this->action->id;        ?></h1>
<?php $this->widget('zii.widgets.CDetailView', array(
    'data' => $deliveryHeader,
    'attributes' => array(
        array(
            'label' => 'Surat Jalan #',
            'value' => $deliveryHeader->getCodeNumber(DeliveryHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($deliveryHeader, 'date'))),
        ),
        array(
            'label' => 'Sales Order #',
            'value' => $deliveryHeader->orderTransactionHeader->getCodeNumber(OrderTransactionHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Customer SJ #',
            'value' => $deliveryHeader->orderTransactionHeader->orderReceiveHeader->customer_delivery_number,
        ),
        array(
            'label' => 'Customer Billing',
            'value' => $deliveryHeader->orderTransactionHeader->customerIdBilling->company,
        ),
        array(
            'label' => 'Customer Shipping',
            'value' => $deliveryHeader->orderTransactionHeader->customerIdShipping->company,
        ),
        array(
            'label' => 'PO Customer #',
            'value' => $deliveryHeader->orderTransactionHeader->reference_number,
        ),
        array(
            'label' => 'Note',
            'value' => $deliveryHeader->note,
        ),        
    ),
)); ?>

<br />

<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width:10%">Nama Barang</th>
        <th style="text-align: center">Material</th>
        <th style="text-align: center; width:10%">Proses HT</th>
        <th style="text-align: center; width:10%">HRC</th>
        <th style="text-align: center; width:10%">Certificate #</th>
        <th style="text-align: center; width:10%">Qty (Pcs)</th>
        <th style="text-align: center; width:10%">Berat (Kg)</th>
        <th style="text-align: center; width:10%">Satuan</th>
    </tr>
    <?php foreach ($deliveryHeader->deliveryDetails as $i => $detail): ?>
        <tr style="background-color: azure">
            <td>  
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.item_name')); ?>                   
            </td>    
            
            <td>
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.material_name')); ?>
            </td>
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.processType.name')); ?>
            </td>   
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.material_hardness')); ?>
            </td>   
            
            <td style="text-align: center">
                <?php echo CHtml::encode($detail->certificateHeader->getCodeNumber(CertificateHeader::CN_CONSTANT)); ?>
            </td>   
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'quantity')); ?>
            </td>            
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'weight')); ?>
            </td>     
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.unit.name')); ?>
            </td>   
        </tr>
    <?php endforeach; ?>
</table>    

<br />

<div id="link">
    <?php echo CHtml::link('Create', array('transactionOrderList')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $deliveryHeader->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $deliveryHeader->id), array('target' => '_blank')); ?>
</div>

