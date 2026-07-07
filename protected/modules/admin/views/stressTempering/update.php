<?php
$this->breadcrumbs = array(
	'Materials'=>array('admin'),
//	$material->name=>array('view', 'id'=>$material->id),
	'Update',
);

$this->menu = array(
//	array('label'=>'List Material', 'url'=>array('index')),
	array('label'=>'Create Material', 'url'=>array('create')),
	array('label'=>'View Material', 'url'=>array('view', 'id'=>$material->id)),
	array('label'=>'Manage Material', 'url'=>array('admin')),
);
?>

<h1>Update Stress Tempering <?php echo $material->id; ?></h1>

<?php echo $this->renderPartial('_form', array('material'=>$material,)); ?>