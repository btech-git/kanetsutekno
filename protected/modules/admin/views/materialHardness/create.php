<?php
$this->breadcrumbs = array(
	'Material Hardnesses'=>array('admin'),
	'Create',
);

$this->menu = array(
//	array('label'=>'List MaterialHardness', 'url'=>array('index')),
	array('label'=>'Manage MaterialHardness', 'url'=>array('admin')),
);
?>

<h1>Create MaterialHardness</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>