<?php
//$purchase as a PurchaseHeader model

$this->breadcrumbs = array(
    'Sale Order' => array('orderReceiveList'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Sale Order View<?php //echo $this->id . '/' . $this->action->id;   ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $saleOrder,
    'attributes' => array(
        array(
            'label' => 'SO #',
            'value' => $saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($saleOrder, 'date'))),
        ),
        array(
            'label' => 'Customer',
            'value' => $saleOrder->customer->company,
        ),
        array(
            'label' => 'Salesman',
            'value' => $saleOrder->customer->employeeIdSalesman->name,
        ),
        array(
            'label' => 'Customer SJ#',
            'value' => $saleOrder->delivery_number_reference,
        ),
        array(
            'label' => 'Proses HT',
            'value' => $saleOrder->processType->name,
        ),
        array(
            'label' => 'Material',
            'value' => $saleOrder->materialEquivalent->name,
        ),
        array(
            'label' => 'Kekerasan',
            'value' => $saleOrder->material_hardness,
        ),
//        array(
//            'label' => 'Ketebalan',
//            'value' => CHtml::encode(CHtml::value($saleOrder, 'materialThickness.thickness')),
//        ),
        array(
            'label' => 'Engineering History',
            'value' => CHtml::encode(CHtml::value($saleOrder, 'engineering_history')),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($saleOrder, 'note')),
        ),
    ),
));
?>

<br />

<div>
    <table style="border: 1px solid">
        <tr>
            <th style="border-bottom: 1px solid; background-color: skyblue">Check List</th>
            <th style="border-bottom: 1px solid; background-color: skyblue">Result</th>
        </tr>
        <?php if ((int)$saleOrder->processType->is_using_depth === 1): ?>        
            <tr>
                <td>Material diragukan</td>
                <td><?php echo CHtml::encode(CHtml::value($saleOrder, 'material_doubtful') ? 'Ya' : 'Tidak'); ?></td>
            </tr>
            <tr>
                <td>Design kritis</td>
                <td><?php echo CHtml::encode(CHtml::value($saleOrder, 'design') ? 'Ya' : 'Tidak'); ?></td>
            </tr>
            <tr>
                <td>Sudah pernah di Nitriding</td>
                <td><?php echo CHtml::encode(CHtml::value($saleOrder, 'nitriding_processed') ? 'Ya' : 'Tidak'); ?></td>
            </tr>
            <tr>
                <td>Resiko deformasi</td>
                <td><?php echo CHtml::encode(CHtml::value($saleOrder, 'risk') ? 'Ya' : 'Tidak'); ?></td>
            </tr>                 
        <?php elseif ((int)$saleOrder->processType->is_using_depth === 0): ?>
            <tr>
                <td>Jenis material diragukan</td>
                <td><?php echo CHtml::encode(CHtml::value($saleOrder, 'material_doubtful') ? 'Ya' : 'Tidak'); ?></td>
            </tr>   
            <tr>
                <td>Design kritis</td>
                <td><?php echo CHtml::encode(CHtml::value($saleOrder, 'design') ? 'Ya' : 'Tidak'); ?></td>
            </tr>   
            <tr>
                <td>Wire Cut</td>
                <td><?php echo CHtml::encode(CHtml::value($saleOrder, 'wire_cut') ? 'Ya' : 'Tidak'); ?></td>
            </tr>    
            <tr>
                <td>Design tidak simetris</td>
                <td><?php echo CHtml::encode(CHtml::value($saleOrder, 'asymmetrical_design') ? 'Ya' : 'Tidak'); ?></td>
            </tr>         
            <tr>
                <td>Resiko deformasi</td>
                <td><?php echo CHtml::encode(CHtml::value($saleOrder, 'risk') ? 'Ya' : 'Tidak'); ?></td>
            </tr>   
            <tr>
                <td>Sudah pernah dikeraskan</td>
                <td><?php echo CHtml::encode(CHtml::value($saleOrder, 'is_hardness') ? 'Ya' : 'Tidak'); ?></td>
            </tr>        
            <tr>
                <td>Sudah flame harden</td>
                <td><?php echo CHtml::encode(CHtml::value($saleOrder, 'is_flame_harden') ? 'Ya' : 'Tidak'); ?></td>
            </tr>                   
        <?php endif; ?>
    </table>    
</div>

<br />

<?php $this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'sale-order-receive-grid',
    'dataProvider' => $detailsDataProvider,
    'htmlOptions' => array(
        'margin' => '0px'
    ),
    'columns' => array(
        'orderReceiveDetail.item_name: Nama Barang',
        'orderReceiveDetail.material_name: Material',
        'orderReceiveDetail.processType.name: Jenis Proses',
        'orderReceiveDetail.material_hardness: HRC',
        'orderReceiveDetail.dimension: Dimensi',
        'orderReceiveDetail.weight: Berat (kg)',
        'orderReceiveDetail.quantity: Quantity',
        'orderReceiveDetail.unit.name: Satuan',
    ),
)); ?>

<br />
<div id="link">
    <?php echo CHtml::link('Create', array('orderReceiveList')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $saleOrder->id)); ?>
    <?php echo CHtml::link('Add / Edit Image', array('image', 'id' => $saleOrder->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $saleOrder->id), array('target' => '_blank')); ?>
</div>

<br/>
<?php if (isset($saleOrder->filename)): ?>
    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/saleOrder/' . $saleOrder->filename, '', array('width' => '30%')); ?>
<?php endif; ?>
