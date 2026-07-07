<?php
$this->breadcrumbs = array(
	'Process Types'=>array('admin'),
	$model->name,
);

$this->menu = array(
//	array('label'=>'List ProcessType', 'url'=>array('index')),
	array('label'=>'Create ProcessType', 'url'=>array('create')),
	array('label'=>'Update ProcessType', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete ProcessType', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage ProcessType', 'url'=>array('admin')),
);
?>

<h1>View ProcessType #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
		'status',
	),
)); ?>
