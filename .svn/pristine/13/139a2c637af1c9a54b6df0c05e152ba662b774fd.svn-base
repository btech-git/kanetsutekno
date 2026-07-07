<?php

class TaxNumberController extends CrudController
{
	public $layout = '//layouts/column2';

	public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view'
                || $filterChain->action->id === 'update'
                || $filterChain->action->id === 'admin') {
            if (!(Yii::app()->user->checkAccess('master') ))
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

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		if (isset($_POST['TaxNumber']))
		{
			$model->attributes = $_POST['TaxNumber'];
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('update', array(
			'model'=>$model,
		));
	}

	public function actionAdmin()
	{
		$model = new TaxNumber('search');
		$model->unsetAttributes();
		if (isset($_GET['TaxNumber']))
			$model->attributes = $_GET['TaxNumber'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}

	public function loadModel($id)
	{
		$model = TaxNumber::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
