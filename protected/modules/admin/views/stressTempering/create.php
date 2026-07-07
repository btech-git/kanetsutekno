<?php
$this->breadcrumbs = array(
	'Materials'=>array('admin'),
	'Create',
);

$this->menu = array(
//	array('label'=>'List Material', 'url'=>array('index')),
	array('label'=>'Manage Material', 'url'=>array('admin')),
);
?>

<h1>Create Stress Tempering</h1>

<?php echo $this->renderPartial('_form', array('material'=>$material)); ?>