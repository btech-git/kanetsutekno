
<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/dropzone.css" />

<h1>Update Image <?php echo $saleOrder->header->id; ?></h1>

<div class="image_upload_div">
	<form action="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=transaction/saleOrder/image&id=<?php echo $saleOrder->header->id;?>" method="post" enctype="multipart/form-data">
		<input type="file" name="uploadimg"/>
		<span><?php if(isset($error['uploadimg'])) echo $error['uploadimg'][0]; ?></span>

		<?php echo CHtml::submitButton('Save'); ?>
    </form>
</div> 	

 <?php echo CHtml::link('Back to View', array('view', 'id'=>$saleOrder->header->id));  ?>

<!-- <script src="js/dropzone.js"></script> -->
