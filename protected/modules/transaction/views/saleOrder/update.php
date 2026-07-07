<?php
$this->breadcrumbs = array(
    'Sale Order' => array('admin'),
    'Update',
);
?>

<h1>Update Order Sheet</h1>

<?php
echo $this->renderPartial('_form', array(
    'saleOrder' => $saleOrder,
    'materialEquivalent' => $materialEquivalent,
	'materialEquivalentDataProvider' => $materialEquivalentDataProvider,
));
?>
