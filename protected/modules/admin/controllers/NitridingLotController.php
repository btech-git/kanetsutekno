<?php

class NitridingLotController extends CrudController
{
	public $layout = '//layouts/column2';

	public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view'
                || $filterChain->action->id === 'create'
                || $filterChain->action->id === 'update'
                || $filterChain->action->id === 'admin'
                || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('master') ))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('administrator')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

	public function actionView($id)
	{
		$this->render('view', array(
			'model'=>$this->loadModel($id),
		));
	}

	public function actionCreate()
	{
		$model = new NitridingLot;

		if (isset($_POST['NitridingLot']))
		{
			$model->attributes = $_POST['NitridingLot'];
           	
			$model->cn_month = Yii::app()->dateFormatter->format('M', strtotime(date('Y-m-d')));
            $model->cn_year = Yii::app()->dateFormatter->format('yy', strtotime(date('Y-m-d')));
			
			$model->generateCodeNumber($model->cn_month, $model->cn_year);

			$targetDir = dirname(Yii::app()->request->scriptFile) . '/images/nitridingLot/';
            $fileName_diffusion = CUploadedFile::getInstanceByName('upload_diffusion');
 			$filename_compound_layer = CUploadedFile::getInstanceByName('upload_compound_layer');

            $targetFile_diffusion = $targetDir . $fileName_diffusion;
            $targetFile_compound_layer = $targetDir . $filename_compound_layer;

            $model->filename_diffusion = $fileName_diffusion;
            $model->filename_compound_layer = $filename_compound_layer;

            if ($model->save()){
            	move_uploaded_file($_FILES['upload_diffusion']['tmp_name'], $targetFile_diffusion);
            	move_uploaded_file($_FILES['upload_compound_layer']['tmp_name'], $targetFile_compound_layer);
            	$this->redirect(array('view', 'id'=>$model->id));
            }
				
		}

		$this->render('create', array(
			'model'=>$model,
		));
	}

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		if (isset($_POST['NitridingLot']))
		{
			$model->attributes = $_POST['NitridingLot'];

			if (!empty($_FILES)) {
				$targetDir = dirname(Yii::app()->request->scriptFile) . '/images/nitridingLot/';
	            $fileName_diffusion = CUploadedFile::getInstanceByName('upload_diffusion');
	 			$fileName_compound_layer = CUploadedFile::getInstanceByName('upload_compound_layer');

	            $targetFile_diffusion = $targetDir . $fileName_diffusion;
	            $targetFile_compound_layer = $targetDir . $fileName_compound_layer;

	            if($fileName_diffusion != '')
	            	$model->filename_diffusion = $fileName_diffusion;

	            if($fileName_compound_layer != '')
	            	$model->filename_compound_layer = $fileName_compound_layer;
	        }
			if ($model->save()){
				
				if (!empty($_FILES)) {
					move_uploaded_file($_FILES['upload_diffusion']['tmp_name'], $targetFile_diffusion);
            		move_uploaded_file($_FILES['upload_compound_layer']['tmp_name'], $targetFile_compound_layer);
		        }

		        $this->redirect(array('view', 'id'=>$model->id));
			}
				
		}

		$this->render('update', array(
			'model'=>$model,
		));
	}

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$this->loadModel($id)->delete();

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	public function actionIndex()
	{
		$dataProvider = new CActiveDataProvider('NitridingLot');
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionAdmin()
	{
		$model = new NitridingLot('search');
		$model->unsetAttributes();
		if (isset($_GET['NitridingLot']))
			$model->attributes = $_GET['NitridingLot'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}

	public function loadModel($id)
	{
		$model = NitridingLot::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
    
}
