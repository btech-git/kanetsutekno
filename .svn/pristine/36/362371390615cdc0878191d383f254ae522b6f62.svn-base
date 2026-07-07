<?php
$this->breadcrumbs = array(
    'Batch Process' => array('create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Batch Process View<?php //echo $this->id . '/' . $this->action->id;        ?></h1>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $batchProcess,
    'attributes' => array(
        array(
            'label' => 'Batch #',
            'value' => $batchProcess->getCodeNumber(BatchProcessHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($batchProcess, 'date'))),
        ),
        array(
            'label' => 'Note',
            'value' => $batchProcess->note,
        ),        
    ),
));
?>

<br />

<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="width: 15%; border-right: 1px solid; text-align: center; border-bottom: 1px solid">PK #</th>
        <th style="width: 15%; border-right: 1px solid; text-align: center; border-bottom: 1px solid">Tanggal</th>
        <th style="width: 15%; border-right: 1px solid; text-align: center; border-bottom: 1px solid">Material</th>
        <th style="width: 30%; border-right: 1px solid; text-align: center; border-bottom: 1px solid">Customer</th>
        <th style="width: 15%; border-right: 1px solid; text-align: center; border-bottom: 1px solid">Proses</th>
        <th style="width: 10%; text-align: center; border-bottom: 1px solid">Berat</th>
    </tr>
    <?php foreach ($batchProcess->batchProcessDetails(array('condition' => 'is_inactive = 0')) as $i => $detail): ?>
        <tr>
            <td style="border-right: 1px solid">
                <?php echo CHtml::encode($detail->workOrderHeader->getCodeNumber(WorkOrderHeader::CN_CONSTANT)); ?>
            </td>
            <td style="border-right: 1px solid; text-align: center">
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($detail, 'workOrderHeader.date'))); ?>
            </td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::encode(CHtml::value($detail, 'material.name')); ?>
            </td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::encode(CHtml::value($detail, 'workOrderHeader.saleOrder.customer.company')); ?>
            </td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::encode(CHtml::value($detail, 'processType.name')); ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<br />

<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="width: 70%; border-right: 1px solid; text-align: center; border-bottom: 1px solid">Proses</th>
        <th style="width: 30%; border-left: 1px solid; text-align: center; border-bottom: 1px solid">Berat</th>
    </tr>
    <?php $lastId = '';?>
    <?php foreach ($batchProcess->batchProcessDetails(array('order' => 'process_type_id')) as $i => $detail): ?>
        <?php $processTypeId = CHtml::value($detail, 'process_type_id'); ?>
        <?php if ($lastId !== $processTypeId && !$detail->is_inactive): ?>
            <tr>
                <td style="border-right: 1px solid">
                    <?php echo CHtml::encode(CHtml::value($detail, 'processType.name')); ?>
                </td>
                <td style="border-left: 1px solid; text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $batchProcess->getTotalWeightByProcessType($processTypeId))); ?>
                </td>
            </tr>
        <?php endif; ?>
        <?php $lastId = $processTypeId; ?>
    <?php endforeach; ?>
</table>

<br />

<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="width: 70%; border-right: 1px solid; text-align: center; border-bottom: 1px solid">Material</th>
        <th style="width: 30%; border-left: 1px solid; text-align: center; border-bottom: 1px solid">Berat</th>
    </tr>
    <?php $lastId = '';?>
    <?php foreach ($batchProcess->batchProcessDetails(array('order' => 'material_id')) as $i => $detail): ?>
        <?php $materialId = CHtml::value($detail, 'material_id'); ?>
        <?php if ($lastId !== $materialId && !$detail->is_inactive): ?>
            <tr>
                <td style="border-right: 1px solid">
                    <?php echo CHtml::encode(CHtml::value($detail, 'material.name')); ?>
                </td>
                <td style="border-left: 1px solid; text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $batchProcess->getTotalWeightByMaterial($materialId))); ?>
                </td>
            </tr>
        <?php endif; ?>
        <?php $lastId = $materialId; ?>
    <?php endforeach; ?>
</table>

<br />

<table>
    <tr style="background-color: skyblue">
        <td style="text-align: right; width: 70%; font-weight: bold">Total KG:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($batchProcess, 'weight')))); ?>
        </td>
    </tr>

</table>

<br />

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $batchProcess->id)); ?>
    <?php echo CHtml::link('Add / Edit Image', array('image', 'id' => $batchProcess->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $batchProcess->id), array('target' => '_blank')); ?>
</div>


<br/>
<?php if (isset($batchProcess->filename)): ?>
    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/batchProcess/' . $batchProcess->filename, '', array('width' => '30%')); ?>
<?php endif; ?>
