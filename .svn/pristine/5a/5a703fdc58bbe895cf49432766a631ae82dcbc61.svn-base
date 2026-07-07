<?php
$this->breadcrumbs = array(
	'Materials'=>array('admin'),
	$material->name,
);

$this->menu = array(
	array('label'=>'Create Material', 'url'=>array('create')),
	array('label'=>'Update Material', 'url'=>array('update', 'id'=>$material->id)),
	array('label'=>'Manage Material', 'url'=>array('admin')),
);
?>

<h1>View Material #<?php echo $material->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$material,
	'attributes'=>array(
		'id',
		'name',
        array(
            'label' => 'Annealing Temperature',
            'value' => $material->austenite_temperature
        ),
		'status',
	),
)); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'detail-equivalent-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'name: Nama Alias',
    ),
)); ?>

<div>
    <table style="border: 1px solid">
        <tr style="background-color: skyblue">
            <th colspan="4" style="text-align: center">Standard Process</th>
        </tr>
        <tr>
            <td>
                Annealing
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($material, 'process_temperature')); ?> &#8451;
            </td>
            <td style="text-align: center">
                Waktu
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($material, 'process_time')); ?>
            </td>
        </tr>
        <tr>
            <td>
                Cooling 1
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($material, 'cooling_temperature_1')); ?> &#8451;
            </td>
            <td style="text-align: center">
                Waktu
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($material, 'cooling_time_1')); ?>
            </td>
        </tr>
        <tr>
            <td>
                Cooling 2
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($material, 'cooling_temperature_2')); ?>  &#8451;
            </td>
            <td style="text-align: center">
                Waktu
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($material, 'cooling_time_2')); ?>
            </td>
        </tr>
        <tr>
            <td>
                Slow Cooling
            </td>
            <td colspan="3">&nbsp;</td>
        </tr>
    </table>
</div>