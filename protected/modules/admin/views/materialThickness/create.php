<?php
$this->breadcrumbs = array(
	'Material Thicknesses'=>array('admin'),
	'Create',
);

$this->menu = array(
//	array('label'=>'List MaterialThickness', 'url'=>array('index')),
	array('label'=>'Manage MaterialThickness', 'url'=>array('admin')),
);
?>

<h1>Create MaterialThickness</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>