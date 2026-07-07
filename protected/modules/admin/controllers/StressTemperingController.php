<?php

class StressTemperingController extends CrudController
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

	public function actionCreate()
	{
		$material = $this->instantiate(null);
		$material->header->type = Material::STRESS_TEMPERING;
		if (isset($_POST['Material']))
		{
			$this->loadState($material);
			if ($material->save(Yii::app()->db))
				$this->redirect(array('view', 'id'=>$material->header->id));
		}

		$this->render('create', array(
			'material'=>$material,
		));
	}

	public function actionUpdate($id)
	{
		$material = $this->instantiate($id);

		if (isset($_POST['Material']))
		{
			$this->loadState($material);
			if ($material->save(Yii::app()->db))
				$this->redirect(array('view', 'id'=>$material->header->id));
		}

		$this->render('update', array(
			'material'=>$material,
		));
	}

	public function actionView($id)
	{
		$material = $this->loadModel($id);
		
        $criteria = new CDbCriteria;
        $criteria->compare('material_id', $material->id);
        $criteria->compare('is_inactive', 0);
		
        $countEquivalents = count($material->materialEquivalents);
        $detailsDataProvider = new CActiveDataProvider('MaterialEquivalent', array(
			'criteria' => $criteria,
			'pagination' => array(
				'pageSize' => $countEquivalents,
			),
		));

		$this->render('view', array(
			'material'=>$material,
			'detailsDataProvider' => $detailsDataProvider,
		));
	}

//	public function actionDelete($id)
//	{
//		if (Yii::app()->request->isPostRequest)
//		{
//			$this->loadModel($id)->delete();
//
//			if (!isset($_GET['ajax']))
//				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
//		}
//		else
//			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
//	}

	public function actionAdmin()
	{
		$model = new Material('search');
		$model->unsetAttributes(); 
        
        $dataProvider = $model->search();
        $dataProvider->criteria->compare('t.type', Material::STRESS_TEMPERING);
        
		if (isset($_GET['Material']))
			$model->attributes = $_GET['Material'];
        
		$this->render('admin', array(
			'model'=>$model,
            'dataProvider' => $dataProvider,
		));
	}

	public function actionAjaxAddEquivalent($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$material = $this->instantiate($id);
			$this->loadState($material);
			
			$material->details[] = new MaterialEquivalent();
			
			$this->renderPartial('_detailEquivalent', array(
				'material' => $material
			));
		}
	}
	
	public function actionAjaxHtmlRemoveEquivalent($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$material = $this->instantiate($id);
			
			$this->loadState($material);

			array_splice($material->details, $index, 1);

			$this->renderPartial('_detailEquivalent', array(
				'material' => $material
			));
		}
	}
	
	public function instantiate($id)
	{
		if (empty($id))
			$material = new MaterialEquivalentDetail(new Material(), array());
		else
		{
			$materialHeader = $this->loadModel($id);
			$material = new MaterialEquivalentDetail($materialHeader, 
				$materialHeader->materialEquivalents
			);
		}
		
		return $material;
	}
	
	public function loadModel($id)
	{
		$model = Material::model()->resetScope()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
	
	public function loadState($material)
	{		
		if (isset($_POST['Material']))											//assign Product header attributes
			$material->header->attributes = $_POST['Material'];
		
		if (isset($_POST['MaterialEquivalent']))										//assign ProductColor atttributes
        {
            foreach ($_POST['MaterialEquivalent'] as $i => $item)
            {
                if (isset($material->details[$i]))
                    $material->details[$i]->attributes = $item;
                else
                {
                    $materialEquivalent = new MaterialEquivalent();
                    $materialEquivalent->attributes = $item;
                    $material->details[] = $materialEquivalent;
                }
            }
            if (count($_POST['MaterialEquivalent']) < count($material->details))
                array_splice($material->details, $i + 1);
        }
		else
			$material->details = array();
		
	}
}
