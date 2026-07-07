<?php
$this->breadcrumbs = array(
	'Material Thicknesses'=>array('admin'),
	$model->id,
);

$this->menu = array(
//	array('label'=>'List MaterialThickness', 'url'=>array('index')),
	array('label'=>'Create MaterialThickness', 'url'=>array('create')),
	array('label'=>'Update MaterialThickness', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete MaterialThickness', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage MaterialThickness', 'url'=>array('admin')),
);
?>

<h1>View MaterialThickness #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'thickness',
		'preheat_650',
		'preheat_850',
		'austenite',
		'material_id',
		'status',
	),
)); ?>
