<?php
$this->breadcrumbs = array(
	'Material Hardnesses'=>array('admin'),
	$model->id,
);

$this->menu = array(
//	array('label'=>'List MaterialHardness', 'url'=>array('index')),
	array('label'=>'Create MaterialHardness', 'url'=>array('create')),
	array('label'=>'Update MaterialHardness', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete MaterialHardness', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage MaterialHardness', 'url'=>array('admin')),
);
?>

<h1>View MaterialHardness #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'hardness',
		'tempering_1',
		'tempering_2',
		'material_id',
		'status',
	),
)); ?>
