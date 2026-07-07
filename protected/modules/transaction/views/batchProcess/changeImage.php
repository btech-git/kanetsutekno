
<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/dropzone.css" />

<h1>Update Image <?php echo $batchProcess->header->id; ?></h1>

<div class="image_upload_div">
	<form action="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=transaction/batchProcess/image&id=<?php echo $batchProcess->header->id;?>" method="post" enctype="multipart/form-data">
		<input type="file" name="uploading"/>
		<span><?php if(isset($error['uploading'])) echo $error['uploading'][0]; ?></span>

		<?php echo CHtml::submitButton('Save'); ?>
    </form>
</div> 	

 <?php echo CHtml::link('Back to View', array('view', 'id'=>$batchProcess->header->id));  ?>

<!-- <script src="js/dropzone.js"></script> -->
