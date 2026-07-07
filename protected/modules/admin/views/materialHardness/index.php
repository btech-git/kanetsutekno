<?php
$this->breadcrumbs = array(
	'Material Hardnesses',
);

$this->menu = array(
	array('label'=>'Create MaterialHardness', 'url'=>array('create')),
	array('label'=>'Manage MaterialHardness', 'url'=>array('admin')),
);
?>

<h1>Material Hardnesses</h1>

<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
)); ?>
