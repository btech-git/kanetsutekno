<?php

class CarburizingController extends CrudController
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
		$material->header->type = Material::CARBURIZING;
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
        $detailEquivalentsDataProvider = new CActiveDataProvider('MaterialEquivalent', array(
			'criteria' => $criteria,
			'pagination' => array(
				'pageSize' => $countEquivalents,
			),
		));

        $countHardnesses = count($material->materialHardnesses);
        $detailHardnessesDataProvider = new CActiveDataProvider('MaterialHardness', array(
			'criteria' => $criteria,
			'pagination' => array(
				'pageSize' => $countHardnesses,
			),
		));

        $countThicknesses = count($material->materialThicknesses);
        $detailThicknessesDataProvider = new CActiveDataProvider('MaterialThickness', array(
			'criteria' => $criteria,
			'pagination' => array(
				'pageSize' => $countThicknesses,
			),
		));

		$this->render('view', array(
			'material'=>$material,
			'detailEquivalentsDataProvider' => $detailEquivalentsDataProvider,
			'detailHardnessesDataProvider' => $detailHardnessesDataProvider,
			'detailThicknessesDataProvider' => $detailThicknessesDataProvider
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
		$dataProvider = new CActiveDataProvider('Material');
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionAdmin()
	{
		$model = new Material('search');
		$model->unsetAttributes(); 
        
        $dataProvider = $model->search();
        $dataProvider->criteria->compare('t.type', 2);
        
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
			
			$material->detailEquivalents[] = new MaterialEquivalent();
			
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

			array_splice($material->detailEquivalents, $index, 1);

			$this->renderPartial('_detailEquivalent', array(
				'material' => $material
			));
		}
	}
	
	public function actionAjaxAddHardness($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$material = $this->instantiate($id);
			$this->loadState($material);
			
			$material->detailHardnesses[] = new MaterialHardness();
			
			$this->renderPartial('_detailHardness', array(
				'material' => $material
			));
		}
	}
	
	public function actionAjaxHtmlRemoveHardness($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$material = $this->instantiate($id);
			
			$this->loadState($material);

			array_splice($material->detailHardnesses, $index, 1);

			$this->renderPartial('_detailHardness', array(
				'material' => $material
			));
		}
	}
	
	public function actionAjaxAddThickness($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$material = $this->instantiate($id);
			$this->loadState($material);
			
			$material->detailThicknesses[] = new MaterialThickness();
			
			$this->renderPartial('_detailThickness', array(
				'material' => $material
			));
		}
	}
	
	public function actionAjaxHtmlRemoveThickness($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$material = $this->instantiate($id);
			
			$this->loadState($material);

			array_splice($material->detailThicknesses, $index, 1);

			$this->renderPartial('_detailThickness', array(
				'material' => $material
			));
		}
	}
	
	public function instantiate($id)
	{
		if (empty($id))
			$material = new MaterialExpansion(new Material(), array(), array(), array());
		else
		{
			$materialHeader = $this->loadModel($id);
			$material = new MaterialExpansion($materialHeader, 
				$materialHeader->materialEquivalents, 
				$materialHeader->materialThicknesses, 
				$materialHeader->materialHardnesses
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
                if (isset($material->detailEquivalents[$i]))
                    $material->detailEquivalents[$i]->attributes = $item;
                else
                {
                    $materialEquivalent = new MaterialEquivalent();
                    $materialEquivalent->attributes = $item;
                    $material->detailEquivalents[] = $materialEquivalent;
                }
            }
            if (count($_POST['MaterialEquivalent']) < count($material->detailEquivalents))
                array_splice($material->detailEquivalents, $i + 1);
        }
		else
			$material->detailEquivalents = array();
		
		if (isset($_POST['MaterialThickness']))										//assign ProductColorSize attributes
        {
            foreach ($_POST['MaterialThickness'] as $i => $item)
            {
                if (isset($material->detailThicknesses[$i]))
                    $material->detailThicknesses[$i]->attributes = $item;
                else
                {
                    $materialThickness = new MaterialThickness();
                    $materialThickness->attributes = $item;
                    $material->detailThicknesses[] = $materialThickness;
                }
            }
            if (count($_POST['MaterialThickness']) < count($material->detailThicknesses))
                array_splice($material->detailThicknesses, $i + 1);
        }
		else
			$material->detailThicknesses = array();
		
		if (isset($_POST['MaterialHardness']))										//assign ProductColorSize attributes
        {
            foreach ($_POST['MaterialHardness'] as $i => $item)
            {
                if (isset($material->detailHardnesses[$i]))
                    $material->detailHardnesses[$i]->attributes = $item;
                else
                {
                    $materialHardness = new MaterialHardness();
                    $materialHardness->attributes = $item;
                    $material->detailHardnesses[] = $materialHardness;
                }
            }
            if (count($_POST['MaterialHardness']) < count($material->detailHardnesses))
                array_splice($material->detailHardnesses, $i + 1);
        }
		else
			$material->detailHardnesses = array();
	}
}
