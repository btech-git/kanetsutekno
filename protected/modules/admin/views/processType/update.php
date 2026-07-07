<?php
$this->breadcrumbs = array(
	'Process Types'=>array('admin'),
	$model->name=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
//	array('label'=>'List ProcessType', 'url'=>array('index')),
	array('label'=>'Create ProcessType', 'url'=>array('create')),
	array('label'=>'View ProcessType', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage ProcessType', 'url'=>array('admin')),
);
?>

<h1>Update ProcessType <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>